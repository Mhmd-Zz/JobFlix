import '../../../core/class/crud.dart';
import '../../../core/constant/apiLinks.dart';

class RecommendedJobPostsModel {

  Crud crud ;
  RecommendedJobPostsModel(this.crud);

  getData(Map data) async {
    var response = await crud.postData(ApiLinks.getRecommendedJobPosts, data);
    print(response);
    return response.fold((l) => l, (r) => r);
  }
}