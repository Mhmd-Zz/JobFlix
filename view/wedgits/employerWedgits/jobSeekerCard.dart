import 'package:flutter/material.dart';

class JobSeekerCard extends StatelessWidget {
  final String title;
  final String location;
  final String salary;
  final String image;
  const JobSeekerCard({super.key, required this.title, required this.location, required this.salary, required this.image});

  @override
  Widget build(BuildContext context) {
    return Container(
      margin: EdgeInsets.only(left: 20),
      width: 300,
      decoration: BoxDecoration(
        borderRadius: BorderRadius.circular(15),
        color: Colors.white,
        border: Border.all(color: Colors.deepPurpleAccent),
      ),
      child: Row(
        children: [
          Padding(
            padding: EdgeInsets.all(8.0),
            child: CircleAvatar(
              backgroundImage: AssetImage("assets/profile.jpg"), // add image
              radius: 28,
            ),
          ),
          Expanded(
            child: Padding(
              padding: EdgeInsets.symmetric(vertical: 10, horizontal: 5),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(title,style: TextStyle(
                      fontWeight: FontWeight.bold,
                      fontSize: 18
                  )),
                  SizedBox(height: 5),
                  Text(location,style: TextStyle(
                      fontSize: 15,
                      color: Colors.grey.shade900
                  )),
                  SizedBox(height: 5),
                  Text(salary,style: TextStyle(
                      fontSize: 16,
                      fontWeight: FontWeight.bold,
                      color: Colors.purple
                  )),
                ],
              ),
            ),
          )
        ],
      ),
    );
  }
}
