import 'package:flutter/material.dart';
import 'package:get/get.dart';
import '../../controller/filtersScreenController.dart';

class FiltersPage extends StatelessWidget {
  const FiltersPage({super.key});

  @override
  Widget build(BuildContext context) {
    final FiltersController controller = Get.put(FiltersController());
    return Scaffold(
      backgroundColor: Colors.white,
      body: SafeArea(
        child: ListView(
          padding: EdgeInsets.all(20),
          children: [
            Row(
              children: [
                IconButton(
                  icon: Icon(Icons.arrow_back, color: Colors.black),
                  onPressed: (){
                    Get.back();
                  },
                ),
                SizedBox(width: 10),
                Text("Set your Filters",style: TextStyle(
                    fontSize: 20,
                    fontWeight: FontWeight.bold
                ),
                )
              ],
            ),
            SizedBox(height: 20),
            Text("Job Type",style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            SizedBox(height: 10),
            Obx(() => Wrap(
              spacing: 15,
              children: [
                "Part-time",
                "Full time",
                "Contract",
                "Project-based"
              ].map((type) => ChoiceChip(
                label: Text(type),
                selected: controller.selectedJobType.value == type,
                onSelected: (_) =>
                controller.selectedJobType.value = type,
                selectedColor: Colors.deepPurple,
                labelStyle: TextStyle(
                    color: controller.selectedJobType.value == type ? Colors.white : Colors.black,
                    fontSize: 16,
                    fontWeight: FontWeight.bold),
              )).toList(),
            )),
            SizedBox(height: 20),
            Divider(height: 30, thickness: 2, indent: 20, endIndent: 20),
            Text("Position Level",style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            SizedBox(height: 10),
            Obx(() => Wrap(
              spacing: 15,
              children: ["Junior", "Senior", "Leader", "Manager"].map((level) => ChoiceChip(
                label: Text(level),
                selected: controller.selectedPosition.value == level,
                onSelected: (_) => controller.selectedPosition.value = level,
                selectedColor: Colors.deepPurple,
                labelStyle: TextStyle(
                    color: controller.selectedPosition.value == level ? Colors.white : Colors.black,
                    fontSize: 16,
                    fontWeight: FontWeight.bold),
              )).toList(),
            )),
            SizedBox(height: 20),
            Divider(height: 30, thickness: 2, indent: 20, endIndent: 20),
            Text("City",style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            SizedBox(height: 10),
            Obx(() => Column(
              children: [
                "Dubai, UAE",
                "Jaddah, KSA",
                "Amman, Jordan",
                "Cairo, Egypt"
              ].map((city) => RadioListTile<String>(
                controlAffinity: ListTileControlAffinity.trailing,
                title: Text(city),
                value: city,
                groupValue: controller.selectedCity.value,
                activeColor: Colors.deepPurple,
                onChanged: (val) =>
                controller.selectedCity.value = val,
              )).toList(),
            )),
            SizedBox(height: 20),
            Divider(height: 30, thickness: 2, indent: 20, endIndent: 20),
            Text("Salary",style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            SizedBox(height: 10),
            Obx(() {
              final range = controller.salaryRange.value;
              return Column(
                children: [
                  RangeSlider(
                    min: 10000,
                    max: 30000,
                    divisions: 20,
                    values: range,
                    activeColor: Colors.deepPurple,
                    onChanged: (values) {
                      controller.salaryRange.value = values;
                    },
                  ),
                  Row(
                    mainAxisAlignment: MainAxisAlignment.spaceBetween,
                    children: [
                      Text("\$${range.start.toInt()}"),
                      Text("\$${range.end.toInt()}"),
                    ],
                  )
                ],
              );
            }),
            SizedBox(height: 20),
            Divider(height: 30, thickness: 2, indent: 20, endIndent: 20),
            Text("Experience",style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            SizedBox(height: 10),
            Obx(() => Column(
              children: [
                "No experience",
                "Less than a year",
                "1–3 years",
                "3–5 years",
                "5–10 years",
                "More than 10 years"
              ].map((exp) => RadioListTile<String>(
                controlAffinity: ListTileControlAffinity.trailing,
                title: Text(exp),
                value: exp,
                groupValue: controller.selectedExperience.value,
                activeColor: Colors.deepPurple,
                onChanged: (val) =>
                controller.selectedExperience.value = val,
              )).toList(),
            )),
            SizedBox(height: 20),
            Divider(height: 30, thickness: 2, indent: 20, endIndent: 20),
            Text("Specializations",style: TextStyle(fontSize: 18, fontWeight: FontWeight.bold)),
            SizedBox(height: 10),
            Obx(() => Column(
              children: [
                "Design",
                "Finance",
                "Education",
                "Health",
                "Restaurant",
                "Programmer",
                "Gigs Experienced"
              ].map((spec) => CheckboxListTile(
                title: Text(spec),
                value: controller.selectedSpecializations.contains(spec),
                activeColor: Colors.deepPurple,
                onChanged: (_) => controller.toggleSpecialization(spec),
              )).toList(),
            )),
            SizedBox(height: 30),
            Row(
              mainAxisAlignment: MainAxisAlignment.spaceBetween,
              children: [
                OutlinedButton(
                  style: OutlinedButton.styleFrom(
                    side: BorderSide(color: Colors.deepPurple),
                    padding:
                    EdgeInsets.symmetric(horizontal: 30, vertical: 15),
                  ),
                  onPressed: () {
                    controller.resetFilters();
                  },
                  child: Text("Reset Filters",style: TextStyle(color: Colors.deepPurple)),
                ),
                ElevatedButton(
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.deepPurple,
                    padding:
                    EdgeInsets.symmetric(horizontal: 40, vertical: 15),
                  ),
                  onPressed: () {},
                  child: Text("SEARCH",
                      style: TextStyle(color: Colors.white)),
                ),
              ],
            )
          ],
        ),
      ),
    );
  }
}