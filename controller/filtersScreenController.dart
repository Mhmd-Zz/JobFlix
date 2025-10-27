import 'package:flutter/material.dart';
import 'package:get/get.dart';

class FiltersController extends GetxController {
  var selectedJobType = RxnString();
  var selectedPosition = RxnString();
  var selectedCity = RxnString();
  var selectedExperience = RxnString();
  var selectedSpecializations = <String>[].obs;
  var salaryRange = RangeValues(13000, 25000).obs;

  void toggleSpecialization(String specialization) {
    if (selectedSpecializations.contains(specialization)) {
      selectedSpecializations.remove(specialization);
    } else {
      selectedSpecializations.add(specialization);
    }
  }

  void resetFilters() {
    selectedJobType.value = null;
    selectedPosition.value = null;
    selectedCity.value = null;
    selectedExperience.value = null;
    selectedSpecializations.clear();
    salaryRange.value = const RangeValues(13000, 25000);
  }
}