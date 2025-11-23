import 'package:ers/pages/emergency_report_page.dart';
import 'package:ers/pages/login.dart';
import 'package:ers/pages/resident_page.dart';
import 'package:flutter/material.dart';

class Setting extends StatefulWidget {
  const Setting({super.key});

  @override
  State<Setting> createState() => _SettingState();
}

class _SettingState extends State<Setting> {
  int currentPage = 0;
  bool isSwitched = false;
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
              "Settings",
              style: TextStyle(fontSize: 20.0, fontWeight: FontWeight.bold),
            ),
          ),
        ),
        body: ListView(
          children: <Widget>[
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 20, bottom: 5),
              child: Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Padding(
                      padding: EdgeInsets.all(20),
                      child: Center(
                        child: Text(
                          "Notifications",
                          style: TextStyle(fontSize: 20),
                        ),
                      ),
                    ),
                    SwitchListTile(
                      title: const Text("Allow Alerts"),
                      value: isSwitched,
                      onChanged: (bool value) {
                        setState(() {
                          isSwitched = value;
                        });
                      },
                      secondary: const Icon(Icons.settings),
                    ),
                    SwitchListTile(
                      title: const Text("Alert Sound and Vibration"),
                      value: isSwitched,
                      onChanged: (bool value) {
                        setState(() {
                          isSwitched = value;
                        });
                      },
                      secondary: const Icon(Icons.settings),
                    ),
                    SwitchListTile(
                      title: const Text("Allow Push Notificaation"),
                      value: isSwitched,
                      onChanged: (bool value) {
                        setState(() {
                          isSwitched = value;
                        });
                      },
                      secondary: const Icon(Icons.settings),
                    ),
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 20, bottom: 5),
              child: Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Padding(
                      padding: EdgeInsets.all(20),
                      child: Center(
                        child: Text(
                          "Privacy Permissions",
                          style: TextStyle(fontSize: 20),
                        ),
                      ),
                    ),
                    SwitchListTile(
                      title: const Text("Allow Location Access"),
                      value: isSwitched,
                      onChanged: (bool value) {
                        setState(() {
                          isSwitched = value;
                        });
                      },
                      secondary: const Icon(Icons.settings),
                    ),
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 20, bottom: 5),
              child: Card(
                child: Column(
                  mainAxisSize: MainAxisSize.min,
                  children: [
                    const Padding(
                      padding: EdgeInsets.all(20),
                      child: Center(
                        child: Text(
                          "Application Preferences",
                          style: TextStyle(fontSize: 20),
                        ),
                      ),
                    ),
                    SwitchListTile(
                      title: const Text("Theme Dark/Light"),
                      value: isSwitched,
                      onChanged: (bool value) {
                        setState(() {
                          isSwitched = value;
                        });
                      },
                      secondary: const Icon(Icons.settings),
                    ),
                  ],
                ),
              ),
            ),
            Container(
              padding: const EdgeInsets.only(
                  left: 20, right: 20, top: 20, bottom: 5),
              child: const Card(
                child: Column(mainAxisSize: MainAxisSize.min, children: [
                  Padding(
                    padding: EdgeInsets.all(20),
                    child: Center(
                      child: Text(
                        "About and Support",
                        style: TextStyle(fontSize: 20),
                      ),
                    ),
                  ),
                  Text("Application Version"),
                  Text("Contact Support"),
                  Text("FAQ"),
                ]),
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
