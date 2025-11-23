import 'package:ers/pages/brt_emergency_page.dart';
import 'package:ers/pages/brt_page.dart';
import 'package:ers/pages/brt_report_page.dart';
import 'package:ers/pages/emergency_report_page.dart';
import 'package:ers/pages/login.dart';
import 'package:flutter/material.dart';

class AdminDashboardPage extends StatefulWidget {
  const AdminDashboardPage({super.key});

  @override
  State<AdminDashboardPage> createState() => _AdminDashboardPageState();
}

class _AdminDashboardPageState extends State<AdminDashboardPage> {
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
          children: const <Widget>[
            Padding(
              padding: EdgeInsets.all(20),
              child: Center(
                child: Text(
                  "Notifications",
                  style: TextStyle(fontSize: 25),
                ),
              ),
            ),
            Text("Analytics Here")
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
                          return const BRTHome();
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
                          return const BRT();
                        },
                      ),
                    );
                  },
                  icon: const Icon(Icons.crisis_alert),
                ),
                label: "Emergencies",
              ),
              BottomNavigationBarItem(
                icon: IconButton(
                  onPressed: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) {
                          return const BRTReport();
                        },
                      ),
                    );
                  },
                  icon: const Icon(Icons.document_scanner_outlined),
                ),
                label: "Reports",
              ),
            ]),
      ),
    );
  }
}
