import '../../../core/class/crud.dart';
import '../../../core/constant/apiLinks.dart';

class UploadCVModel {
  Crud crud;
  UploadCVModel(this.crud);

  Future<dynamic> uploadCV(Map data) async {
    var response = await crud.postData(ApiLinks.uploadCV, data);
    print("📄 CV Upload Response: $response");
    return response.fold((l) => l, (r) => r);
  }
}