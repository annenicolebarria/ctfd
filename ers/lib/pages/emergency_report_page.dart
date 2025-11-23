import 'package:ers/pages/login.dart';
import 'package:ers/pages/resident_page.dart';
import 'package:ers/pages/setting_page.dart';
import 'package:flutter/material.dart';

class EmergencyReport extends StatefulWidget {
  const EmergencyReport({super.key});

  @override
  State<EmergencyReport> createState() => _EmergencyReportState();
}

class _EmergencyReportState extends State<EmergencyReport> {
  int currentPage = 0;
  final _emergencyList = [
    "Earthquake",
    "Fire",
    "Flood",
    "Theft",
    "Car Accident",
    "Medical Emergency"
  ];
  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      home: Scaffold(
        appBar: AppBar(
          toolbarHeight: 100.0,
          elevation: 1,
          leading: Container(
            padding: const EdgeInsets.all(10.0),
            child: const Icon(
              Icons.emergency_share_outlined,
              size: 50.0,
            ),
          ),
          actions: [
            IconButton(
                onPressed: () {
                  Navigator.push(
                    context,
                    MaterialPageRoute(
                      builder: (context) {
                        return const MyLoginPage();
                      },
                    ),
                  );
                },
                icon: const Icon(Icons.logout)),
          ],
          title: const Center(
            child: Text(
              "Emergency",
              style: TextStyle(fontSize: 20.0, fontWeight: FontWeight.bold),
            ),
          ),
        ),
        body: ListView(
          children: <Widget>[
            const Padding(
              padding: EdgeInsets.all(20),
              child: Center(
                child: Text(
                  "Report an Emergency",
                  style: TextStyle(fontSize: 25),
                ),
              ),
            ),
            Padding(
              padding: const EdgeInsets.all(50),
              child: DropdownButtonFormField(
                hint: const Text("Select Type of Emergency"),
                items: _emergencyList.map((e) {
                  return DropdownMenuItem(
                    value: e,
                    child: Text(e),
                  );
                }).toList(),
                onChanged: (value) {},
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 1.0, horizontal: 50.00),
              child: SizedBox(
                child: ElevatedButton(
                  onPressed: () {},
                  style: ButtonStyle(
                    padding: WidgetStateProperty.all(
                      const EdgeInsets.symmetric(
                        vertical: 20.0,
                        horizontal: 50.0,
                      ),
                    ),
                  ),
                  child: const Text("Submit Report"),
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.symmetric(
                  vertical: 20.0, horizontal: 150.00),
              child: const Divider(),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 1.0, horizontal: 50.00),
              child: SizedBox(
                child: ElevatedButton(
                  onPressed: () {},
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.red.shade800,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(
                        vertical: 20.0, horizontal: 50.0),
                  ),
                  child: const Text("Awaiting for Response Team"),
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 1.0, horizontal: 50.00),
              child: SizedBox(
                child: ElevatedButton(
                  onPressed: () {},
                  style: ElevatedButton.styleFrom(
                    backgroundColor: Colors.green.shade800,
                    foregroundColor: Colors.white,
                    padding: const EdgeInsets.symmetric(
                        vertical: 20.0, horizontal: 50.0),
                  ),
                  child: const Text("Help is on the Way"),
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 20, bottom: 5),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.emergency_outlined),
                      title: Text(
                        "Emergency Response Team (Ambulance)",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            "Team Leader:",
                            style: TextStyle(fontWeight: FontWeight.w900),
                          ),
                          Text("Juan Dela Cruz"),
                          Text("Contact Number: (+63) 912-1234-567"),
                        ],
                      ),
                      trailing: Icon(Icons.arrow_circle_right_outlined),
                    )
                  ],
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.only(left: 20, right: 20, top: 5, bottom: 5),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.emergency_outlined),
                      title: Text(
                        "Emergency Response Team (Fire Truck)",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            "Team Leader:",
                            style: TextStyle(fontWeight: FontWeight.w900),
                          ),
                          Text("Juan Dela Cruz"),
                          Text("Contact Number: (+63) 912-1234-567"),
                        ],
                      ),
                      trailing: Icon(Icons.arrow_circle_right_outlined),
                    )
                  ],
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.only(left: 20, right: 20, top: 5, bottom: 5),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.emergency_outlined),
                      title: Text(
                        "Emergency Response Team (Ambulance)",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text(
                            "Team Leader:",
                            style: TextStyle(fontWeight: FontWeight.w900),
                          ),
                          Text("Juan Dela Cruz"),
                          Text("Contact Number: (+63) 912-1234-567"),
                        ],
                      ),
                      trailing: Icon(Icons.arrow_circle_right_outlined),
                    )
                  ],
                ),
              ),
            ),
          ],
        ),
        bottomNavigationBar: BottomNavigationBar(
            currentIndex: currentPage,
            onTap: (value) {
              setState(() {
                currentPage = value;
              });
            },
            elevation: 20,
            items: [
              BottomNavigationBarItem(
                icon: IconButton(
                  onPressed: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) {
                          return const Resident();
                        },
                      ),
                    );
                  },
                  icon: const Icon(Icons.home),
                ),
                label: "Dashboard",
              ),
              BottomNavigationBarItem(
                icon: IconButton(
                  onPressed: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) {
                          return const Setting();
                        },
                      ),
                    );
                  },
                  icon: const Icon(Icons.settings),
                ),
                label: "Settings",
              ),
            ]),
      ),
    );
  }
}
