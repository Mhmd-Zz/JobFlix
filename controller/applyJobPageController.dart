import 'dart:io';
import 'package:get/get.dart';
import 'package:flutter/material.dart';
import 'package:job_flix_application/core/services/myService.dart';
import '../data/auth/jobSeekerData/applyJobModel.dart';

class ApplyJobController extends GetxController {

  final ApplyJobModel applyJobModel;

  ApplyJobController(this.applyJobModel);

  var notesController = TextEditingController();
  var selectedFile = Rx<File?>(null);
  MyServices myServices = Get.find();
  void pickFile(File file) {
    selectedFile.value = file;
  }

  Future<void> submitApplication() async {
    final response = await applyJobModel.apply(
      seekerId: myServices.sharedPreferences.getInt("Seeker_id").toString(),
      jobId: myServices.sharedPreferences.getInt("jobId").toString(),
      notes: notesController.text.trim(),
      cvFile: selectedFile.value,
    );

    final success = response["success"] == true;
    final message = response["message"] ?? "Something went wrong";

    if (success) {
      Get.snackbar(
        "Success",
        message,
        snackPosition: SnackPosition.BOTTOM,
        backgroundColor: Colors.green,
        colorText: Colors.white,
      );
    } else {
      Get.snackbar(
        "Error",
        duration: Duration(seconds: 10),
        message,

        snackPosition: SnackPosition.BOTTOM,
        backgroundColor: Colors.redAccent,
        colorText: Colors.white,
      );
    }
  }

  @override
  void onClose() {
    notesController.dispose();
    super.onClose();
  }
}