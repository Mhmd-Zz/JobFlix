import 'package:get/get.dart';
import '../core/constant/routesNames.dart';

abstract class SearchForJobSeekersController extends GetxController {
  goToFilters();
}

class SearchForJobSeekersControllerImpl extends SearchForJobSeekersController {

  var selectedIndex = Rxn<int>();
  @override
  goToFilters() {
    Get.toNamed(AppRoutes.filtersScreen);
  }

  void selectJobType(int index) {
    selectedIndex.value = index;
  }

}