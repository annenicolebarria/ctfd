import 'package:ers/pages/emergency_report_page.dart';
import 'package:ers/pages/login.dart';
import 'package:ers/pages/setting_page.dart';
import 'package:flutter/material.dart';

class Resident extends StatefulWidget {
  const Resident({super.key});

  @override
  State<Resident> createState() => _ResidentState();
}

class _ResidentState extends State<Resident> {
  int currentPage = 0;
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
              "Dashboard",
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
                  "Notifications",
                  style: TextStyle(fontSize: 25),
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 0, bottom: 10),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.notifications),
                      title: Text(
                        "[UPDATE] Weather",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Text(
                          "TCWS #1 for Dasmariñas. Strong winds (39-61 kph) expected in 36 hrs. Monitor updates. Stay alert. #Bagyong[Name]"),
                    )
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 10, bottom: 10),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.notifications),
                      title: Text(
                        "[UPDATE] Weather",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Text(
                          "TCWS #3 for Central Luzon. Storm-force winds (89-117 kph) expected in 18 hrs. Houses of light materials may sustain damage. Secure property. EVACUATION PREPAREDNESS. #Bagyong[Name]"),
                    )
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 10, bottom: 10),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.notifications),
                      title: Text(
                        "[UPDATE] Earthquake",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Text(
                          "PHIVOLCS: Magnitude [X.X] earthquake at [Location], [Depth]km. No tsunami threat. Expect aftershocks. Be calm, Duck, Cover, Hold. #EarthquakePH"),
                    )
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 10, bottom: 10),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.notifications),
                      title: Text(
                        "[UPDATE] Weather",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Text(
                          "TCWS #1 for Dasmariñas. Strong winds (39-61 kph) expected in 36 hrs. Monitor updates. Stay alert. #Bagyong[Name]"),
                    )
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 10, bottom: 10),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.notifications),
                      title: Text(
                        "[UPDATE] Weather",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Text(
                          "TCWS #1 for Dasmariñas. Strong winds (39-61 kph) expected in 36 hrs. Monitor updates. Stay alert. #Bagyong[Name]"),
                    )
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 10, bottom: 10),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.notifications),
                      title: Text(
                        "[UPDATE] Weather",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Text(
                          "TCWS #1 for Dasmariñas. Strong winds (39-61 kph) expected in 36 hrs. Monitor updates. Stay alert. #Bagyong[Name]"),
                    )
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 10, bottom: 10),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.notifications),
                      title: Text(
                        "[UPDATE] Weather",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Text(
                          "TCWS #1 for Dasmariñas. Strong winds (39-61 kph) expected in 36 hrs. Monitor updates. Stay alert. #Bagyong[Name]"),
                    )
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 10, bottom: 10),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.notifications),
                      title: Text(
                        "[UPDATE] Weather",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Text(
                          "TCWS #1 for Dasmariñas. Strong winds (39-61 kph) expected in 36 hrs. Monitor updates. Stay alert. #Bagyong[Name]"),
                    )
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 10, bottom: 10),
              child: const Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    ListTile(
                      leading: Icon(Icons.notifications),
                      title: Text(
                        "[UPDATE] Weather",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Text(
                          "TCWS #1 for Dasmariñas. Strong winds (39-61 kph) expected in 36 hrs. Monitor updates. Stay alert. #Bagyong[Name]"),
                    )
                  ],
                ),
              ),
            ),
          ],
        ),
        floatingActionButton: FloatingActionButton.large(
          backgroundColor: Colors.red.shade800,
          onPressed: () {
            Navigator.push(
              context,
              MaterialPageRoute(
                builder: (context) {
                  return const EmergencyReport();
                },
              ),
            );
          },
          child: const Icon(
            Icons.crisis_alert_outlined,
            size: 50,
            color: Colors.white,
          ),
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
