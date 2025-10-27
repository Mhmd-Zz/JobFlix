import 'package:flutter/material.dart';
import 'package:get/get.dart';
import '../../../controller/employerProfileController.dart';

class EmployerPosts extends StatelessWidget {
  const EmployerPosts({super.key});

  @override
  Widget build(BuildContext context) {
    EmployerProfileControllerImpl employerProfileController = Get.find<EmployerProfileControllerImpl>();
    return Scaffold(
      appBar: AppBar(
        title: Text("Employer Posts"),
      ),
      body: Obx(() => ListView.builder(
        itemCount: employerProfileController.data.length,
        itemBuilder: (context, index) {
          return Card(
            child: ListTile(
              title: Text(employerProfileController.data[index]['job_name']??"title",style:TextStyle(
                fontWeight: FontWeight.bold,
                fontSize: 20,
                color: Colors.deepPurpleAccent,
              )),
              subtitle: Text(employerProfileController.data[index]['job_details']??"desc",style: TextStyle(
                fontSize: 16,
                color: Colors.black,
              ),),
              trailing: Column(
                children: [
                  Expanded(child: IconButton(onPressed: (){}, icon: Icon(Icons.delete),color: Colors.red)),
                  SizedBox(height: 5),
                  Expanded(child: IconButton(onPressed: (){}, icon: Icon(Icons.edit),color: Colors.green)),
                ],
              ),
            ),
          );
        },
      )),
    );
  }
}
