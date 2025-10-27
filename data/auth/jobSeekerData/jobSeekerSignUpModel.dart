import '../../../core/class/crud.dart';
import '../../../core/constant/apiLinks.dart';

class JobSeekerSignUpModel {

  Crud crud ;
  JobSeekerSignUpModel(this.crud);

  getData(Map data) async {
    var response = await crud.postData(ApiLinks.jobSeekerSignUp, data);
    print(response);
    return response.fold((l) => l, (r) => r);//fold is a function that says : if it is left , do this . If it is right , do that .
  }
}