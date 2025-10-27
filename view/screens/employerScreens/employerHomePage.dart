import 'package:flutter/material.dart';
import 'package:get/get.dart';
import '../../../controller/employerHomePageController.dart';
import '../../../core/services/myService.dart';
import '../../wedgits/employerWedgits/infoCard.dart';
import '../../wedgits/employerWedgits/jobSeekerCard.dart';

class EmployerHomePage extends StatelessWidget {
  EmployerHomePage({super.key});
  final MyServices myServices = Get.find();

  @override
  Widget build(BuildContext context) {
    EmployerHomePageControllerImpl employerHomePageControllerImpl =  Get.put(EmployerHomePageControllerImpl());
    return Scaffold(
      backgroundColor: Color(0xfff7f4ff),
      body: SafeArea(
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Container(
              width: double.infinity,
              decoration: BoxDecoration(
                gradient: LinearGradient(
                  colors: [Color(0xFF6C00FF), Color(0xFF7F1CFF)],
                  begin: Alignment.topLeft,
                  end: Alignment.bottomRight,
                ),
                borderRadius: BorderRadius.only(
                  bottomLeft: Radius.circular(40),
                  bottomRight: Radius.circular(40),
                ),
              ),
              padding: EdgeInsets.all(20),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(
                        "Welcome Back!",
                        style: TextStyle(color: Colors.white, fontSize: 16),
                      ),
                      SizedBox(height: 5),
                      Text(
                        "${myServices.sharedPreferences.getString("Employer_businessName")}",
                        style: TextStyle(
                          color: Colors.white,
                          fontSize: 22,
                          fontWeight: FontWeight.bold,
                        ),
                      ),
                    ],
                  ),
                  CircleAvatar(
                    backgroundColor: Colors.white,
                    child: Icon(Icons.person, color: Colors.purple),
                  ),
                ],
              ),
            ),
            SizedBox(height: 40),
            Padding(
              padding: EdgeInsets.symmetric(horizontal: 20),
              child:TextField(
                  onTap: () {
                    employerHomePageControllerImpl.goToSearchPage();
                  },
                  readOnly: true,
                  decoration: InputDecoration(
                    hintText: "Click Here To Search For Job Seekers",
                    prefixIcon: Icon(Icons.search),
                    border: OutlineInputBorder(
                      borderRadius: BorderRadius.circular(15),
                    ),
                  ),
                ),
              ),
            SizedBox(height: 50),
            Padding(
              padding: EdgeInsets.symmetric(horizontal: 20),
              child: Row(
                mainAxisAlignment: MainAxisAlignment.spaceBetween,
                children: [
                  InfoCard(number: "18",label: "Job Applications Received",color: Colors.deepPurpleAccent),
                  InfoCard(number: "5",label: "Interviews",color: Colors.lightBlueAccent),
                ],
              ),
            ),
            SizedBox(height: 70),
            Padding(
              padding: EdgeInsets.symmetric(horizontal: 20),
              child: Text(
                "Recommended Job Seekers",style: TextStyle(fontWeight: FontWeight.bold, fontSize: 22),
              ),
            ),
            SizedBox(height: 25),
            SizedBox(
              height: 120,
              child: ListView(
                scrollDirection: Axis.horizontal,
                children: [
                  JobSeekerCard(title: "Software Engineer",location: "Dubai, United Arab Emirates",salary: "\$500 - \$1,000", image: ''),
                  JobSeekerCard(title: "UI/UX Designer",location: "Cairo, Egypt",salary: "\$600 - \$1,100", image: ''),
                  JobSeekerCard(title: "Mobile Developer",location: "Amman, Jordan",salary: "\$700 - \$1,200", image: ''),
                ],
              ),
            ),
            SizedBox(height: 60),
            Center(
              child: Text("Post New Job Listing",style: TextStyle(
                  color: Colors.black,
                  fontSize: 18,
                  fontWeight: FontWeight.bold
              )),
            )
          ],
        ),
      ),
        bottomNavigationBar: BottomAppBar(
          color: Colors.deepPurple,
          shape: CircularNotchedRectangle(),
          notchMargin: 8,
          child: Row(
            mainAxisAlignment: MainAxisAlignment.spaceAround,
            children: [
              IconButton(iconSize: 30,
                  icon: Icon(Icons.person),
                  color: Colors.white,
                  onPressed: () {
                    employerHomePageControllerImpl.goToEmployerProfile();
                  }),
              IconButton(iconSize: 30,
                  icon: Icon(Icons.event_note),
                  color: Colors.white,
                  onPressed: () {}),
              SizedBox(width: 40),
              IconButton(iconSize: 30,
                  icon: Icon(Icons.message),
                  color: Colors.white,
                  onPressed: () {}),
              IconButton(iconSize: 30,
                  icon: Icon(Icons.home),
                  color: Colors.white,
                  onPressed: () {}),
            ],
          ),
        ),
      floatingActionButton: FloatingActionButton(
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(30),
        ),
        onPressed: () {
          employerHomePageControllerImpl.goToPostingJobs();
        },
        backgroundColor: Colors.deepPurple,
        child: Icon(Icons.add, size: 32,color: Colors.white),
      ),
      floatingActionButtonLocation: FloatingActionButtonLocation.centerDocked,
    );
  }
}
