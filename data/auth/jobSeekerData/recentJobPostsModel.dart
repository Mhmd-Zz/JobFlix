import '../../../core/class/crud.dart';
import '../../../core/constant/apiLinks.dart';

class RecentJobPostsModel {

  Crud crud ;
  RecentJobPostsModel(this.crud);

  getData() async {
    var response = await crud.postData(ApiLinks.getRecentJobPosts,{});
    print(response);
    return response.fold((l) => l, (r) => r);
  }
}