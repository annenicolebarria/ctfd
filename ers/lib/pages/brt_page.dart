import 'package:ers/pages/brt_emergency_page.dart';
import 'package:ers/pages/brt_report_page.dart';
import 'package:ers/pages/login.dart';
import 'package:flutter/material.dart';

class BRTHome extends StatefulWidget {
  const BRTHome({super.key});

  @override
  State<BRTHome> createState() => _BRTHomeState();
}

class _BRTHomeState extends State<BRTHome> {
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
                  "Data Analytics",
                  style: TextStyle(fontSize: 25),
                ),
              ),
            ),
            Container(
                padding: const EdgeInsets.only(
                    left: 20, right: 20, top: 20, bottom: 5),
                child: const Text("Charts Here")),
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
