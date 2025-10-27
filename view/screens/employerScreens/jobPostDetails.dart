import 'package:flutter/material.dart';
import 'package:get/get.dart';
import 'package:job_flix_application/view/wedgits/auth/customMaterialButton.dart';
import '../../../controller/jobPostDetailsController.dart';
import '../../wedgits/employerWedgits/jobField.dart';
import '../../wedgits/employerWedgits/jobTypeBottomSheet.dart';
import '../../wedgits/employerWedgits/salaryBottomSheet.dart';

class JobPostDetails extends StatelessWidget {
  const JobPostDetails({super.key});

  @override
  Widget build(BuildContext context) {
    JobPostDetailsControllerImpl jobPostDetailsControllerImpl = Get.put(JobPostDetailsControllerImpl());
    return Scaffold(
      backgroundColor: Colors.white,
      appBar: AppBar(
        backgroundColor: Colors.white,
        elevation: 0,
        leading: IconButton(icon:Icon(Icons.arrow_back, color: Colors.black),onPressed: () {
          Get.back();
        }),
      ),
      body: Padding(
        padding: EdgeInsets.all(16.0),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text("Add Job Details Here",style: TextStyle(
                fontSize: 20,
                fontWeight: FontWeight.bold,
                color: Colors.black,
              ),
            ),
            SizedBox(height: 20),
            Obx(() => JobField(title: jobPostDetailsControllerImpl.selectedJobField.value.isEmpty? "Job Field" : jobPostDetailsControllerImpl.selectedJobField.value, onPressed: () {
              showModalBottomSheet(
                context: context,
                backgroundColor: Colors.deepPurpleAccent,
                shape: RoundedRectangleBorder(
                  borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
                ),
                builder: (BuildContext context) {
                  return ListView.builder(
                    itemCount: jobPostDetailsControllerImpl.jobFields.length,
                    itemBuilder: (context, index) {
                      final jobField = jobPostDetailsControllerImpl.jobFields[index];
                      return ListTile(
                        title: Text(jobField),
                        onTap: () {
                          jobPostDetailsControllerImpl.selectedJobField.value = jobField;
                          Get.back();
                        },
                      );
                    },
                  );
                },
              );
            })),
            Obx(() => JobField(title: jobPostDetailsControllerImpl.selectedJobType.value.isEmpty? "Job Type" : jobPostDetailsControllerImpl.selectedJobType.value, onPressed: (){
              showModalBottomSheet(
                  context: context,
                  backgroundColor: Colors.deepPurpleAccent,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
                  ),
                  builder: (BuildContext context) {
                    return JobTypeBottomSheet();
                  }
              );
            })),
            //JobField(title :"Job location", onPressed: () {}),
            Obx(() => JobField(title: jobPostDetailsControllerImpl.salary.value.isEmpty? "Salary And Payment Type" : "${jobPostDetailsControllerImpl.salary.value} ${jobPostDetailsControllerImpl.selectedCurrency.value} ${jobPostDetailsControllerImpl.selectedPaymentMethod.value}", onPressed: (){
              showModalBottomSheet(
                  context: context,
                  isScrollControlled: true,
                  backgroundColor: Colors.deepPurpleAccent,
                  shape: RoundedRectangleBorder(
                    borderRadius: BorderRadius.vertical(top: Radius.circular(20)),
                  ),
                  builder: (BuildContext context) {
                    return DraggableScrollableSheet(
                      expand: false,
                      builder: (_,controller){
                        return SingleChildScrollView(
                          controller: controller,
                          child: SalaryBottomSheet(),
                        );
                      }
                    );
                  });
            })),
            SizedBox(height: 50),
            Container(
                margin: EdgeInsets.symmetric(horizontal: 40),
                child: CustomMaterialButton(text: "POST JOB", buttonColor: Colors.deepPurple, textColor: Colors.white, onPressed:(){
                  jobPostDetailsControllerImpl.postJob();
                })
            )
          ],
        ),
      ),
    );
  }
}