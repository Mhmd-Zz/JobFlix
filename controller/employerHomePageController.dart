import 'package:get/get.dart';
import '../core/constant/routesNames.dart';
import '../core/services/myService.dart';

abstract class EmployerHomePageController extends GetxController{
  goToSearchPage();
  goToEmployerProfile();
  goToEmployerHome();
  goToEmployerInterViews();
  goToEmployerMessages();
  goToPostingJobs();
}

class EmployerHomePageControllerImpl extends EmployerHomePageController{

  MyServices myServices = Get.find();
  var firstname = "".obs;
  var lastname = "".obs;


  initialData() {
    firstname.value = myServices.sharedPreferences.getString("Employer_firstName")!;
    lastname.value = myServices.sharedPreferences.getString("Employer_lastName")!;
  }

  @override
  goToPostingJobs() {
    Get.toNamed(AppRoutes.postingJobs);
  }

  @override
  goToEmployerHome() {}

  @override
  goToEmployerInterViews() {}

  @override
  goToEmployerMessages() {}

  @override
  goToEmployerProfile() {
    Get.toNamed(AppRoutes.employerProfileWelcomingPage);
  }

  @override
  goToSearchPage() {
    Get.toNamed(AppRoutes.searchForJobSeekers);
  }

  @override
  void onInit() {
    initialData();
    super.onInit();
  }


}