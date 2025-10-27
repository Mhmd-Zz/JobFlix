import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:job_flix_application/data/auth/jobSeekerData/recommendedJobPostsModel.dart';
import '../core/class/requestStatus.dart';
import '../core/constant/routesNames.dart';
import '../core/functions/handlingData.dart';
import '../core/services/myService.dart';
import '../data/auth/jobSeekerData/recentJobPostsModel.dart';
import 'auth/jobSeekerSignUpController.dart';
import 'package:html_unescape/html_unescape.dart';

abstract class JobSeekerHomePageController extends GetxController {
  goToSearchPage();
  goToJobSeekerProfile();
  goToJobSeekerHome();
  goToJobSeekerInterViews();
  goToJobSeekerMessages();
}

class JobSeekerHomePageControllerImpl extends JobSeekerHomePageController{
  MyServices myServices = Get.find();
  var firstname = "".obs;
  var lastname = "".obs;
  List recommendedJobs = <Map>[].obs;
  List recentJobs = [].obs;
  MyServices myService = Get.find();
  RecommendedJobPostsModel recommendedJobPostsModel = RecommendedJobPostsModel(Get.find());
  RecentJobPostsModel recentJobPostsModel = RecentJobPostsModel(Get.find());
  JobSeekerSignUpControllerImpl jobSeekerSignUpControllerImpl = JobSeekerSignUpControllerImpl();
  RequestStatus requestStatus = RequestStatus.none;
  bool hasLoaded = false;

  initialData() {
    firstname.value = myServices.sharedPreferences.getString("Seeker_firstName")!;
    lastname.value = myServices.sharedPreferences.getString("Seeker_lastName")!;
  }

  getRecommendedJobs() async {
    final field = myService.sharedPreferences.getString("Seeker_field");
    if (field == null || field.isEmpty) {
      print("field is null or empty");
      return;
    }
    requestStatus = RequestStatus.loading;
    update();
    var response = await recommendedJobPostsModel.getData({"field": field});
    requestStatus = handlingData(response);
    if (requestStatus == RequestStatus.success) {
      if (response['status'] == 'success') {
        final unescape = HtmlUnescape();
        final jobs = (response['data'] as List)
            .map((e) => e as Map<String, dynamic>)
            .map((job) {
          job['job_field'] = unescape.convert(job['job_field']);
          return job;
        })
            .where((job) => job['job_field'] == field)
            .toList();
        recommendedJobs.assignAll(jobs);
        print("Recommended Jobs Loaded: ${recommendedJobs.length}");
      } else {
        recommendedJobs.clear();
        if (!Get.isDialogOpen! && Get.context != null) {
          showDialog(
            context: Get.context!,
            builder: (context) {
              return AlertDialog(
                content: Text("No Recommended Jobs"),
              );
            },
          );
        }
        requestStatus = RequestStatus.failure;
      }
    }
    update();
  }

  getRecentJobs() async {
    requestStatus = RequestStatus.loading;
    update();
    var response = await recentJobPostsModel.getData();
    requestStatus = handlingData(response);
    if (requestStatus == RequestStatus.success) {
      if (response['status'] == 'success') {
        recentJobs.assignAll(response['data']);
        print("Recent Jobs Loaded: ${recentJobs.length}");
      } else {
        recommendedJobs.clear();
        if (!Get.isDialogOpen! && Get.context != null) {
          showDialog(
            context: Get.context!,
            builder: (context) {
              return AlertDialog(
                content: Text("No Recent Jobs"),
              );
            },
          );
        }
        requestStatus = RequestStatus.failure;
      }
    }
    update();
  }

  @override
  goToJobSeekerHome() {
    Get.toNamed(AppRoutes.jobSeekerHomePage);
  }

  @override
  goToJobSeekerInterViews() {}

  @override
  goToJobSeekerMessages() {}

  @override
  goToJobSeekerProfile() {
    Get.toNamed(AppRoutes.jobSeekerProfileWelcomingPage);
  }

  @override
  goToSearchPage() {
    Get.toNamed(AppRoutes.searchForJobs);
  }

  @override
  void onInit() {
    if(!hasLoaded){
      hasLoaded = true;
      initialData();
      Future.delayed(Duration(microseconds: 500),() async {
        await getRecommendedJobs();
        await getRecentJobs();
      });
    }
    super.onInit();
  }

}