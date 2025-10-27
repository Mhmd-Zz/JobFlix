import 'package:get/get.dart';
import '../core/constant/routesNames.dart';

abstract class SearchForJobsController extends GetxController {
  goToFilters();
}

class SearchForJobsControllerImpl extends SearchForJobsController {

  var selectedIndex = Rxn<int>();

  @override
  goToFilters() {
    Get.toNamed(AppRoutes.filtersScreen);
  }

  void selectJobType(int index) {
    selectedIndex.value = index;
  }

}