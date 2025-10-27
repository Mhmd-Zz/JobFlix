import 'dart:io';
import 'package:http/http.dart' as http;
import 'dart:convert';
import '../../../core/constant/apiLinks.dart';

class ProfileInfoModel {
  Future<dynamic> getData(Map<String, String> data, File? cvFile) async {
    var uri = Uri.parse(ApiLinks.jobSeekerProfileInfo);
    var request = http.MultipartRequest("POST", uri);


    request.fields.addAll(data);


    if (cvFile != null) {
      request.files.add(
        await http.MultipartFile.fromPath("cv", cvFile.path),
      );
    }

    var streamedResponse = await request.send();
    var response = await http.Response.fromStream(streamedResponse);

    try {
      return json.decode(response.body);
    } catch (e) {
      return {"status": "error", "message": response.body};
    }
  }
}