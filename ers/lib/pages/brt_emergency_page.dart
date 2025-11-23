import 'package:ers/pages/brt_page.dart';
import 'package:ers/pages/brt_report_page.dart';
import 'package:ers/pages/login.dart';
import 'package:flutter/material.dart';

class BRT extends StatefulWidget {
  const BRT({super.key});

  @override
  State<BRT> createState() => _BRTState();
}

class _BRTState extends State<BRT> {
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
                  "Respond to an Emergency",
                  style: TextStyle(fontSize: 25),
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
                        "[Emergency] Earthquake",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text("Requestor Name: Juan Dela Cruz"),
                          Text("Contact Number: (+63) 912-1234-567"),
                          Text(
                              "Address: 112, Leon St., San Dionisio, Dasmariñas, Cavite"),
                          Text("Date Requested: June 3, 2024"),
                          Text("Date Resolved: JUne 12, 2025"),
                        ],
                      ),
                      trailing: Icon(Icons.arrow_circle_right_outlined),
                    )
                  ],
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
                        "[Emergency] Earthquake",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text("Requestor Name: Juan Dela Cruz"),
                          Text("Contact Number: (+63) 912-1234-567"),
                          Text(
                              "Address: 112, Leon St., San Dionisio, Dasmariñas, Cavite"),
                          Text("Date Requested: June 3, 2024"),
                          Text("Date Resolved: June 3, 2024"),
                        ],
                      ),
                      trailing: Icon(Icons.arrow_circle_right_outlined),
                    )
                  ],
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
                        "[Emergency] Earthquake",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text("Requestor Name: Juan Dela Cruz"),
                          Text("Contact Number: (+63) 912-1234-567"),
                          Text(
                              "Address: 112, Leon St., San Dionisio, Dasmariñas, Cavite"),
                          Text("Date Requested: June 3, 2024"),
                          Text("Date Resolved: JUne 12, 2025"),
                        ],
                      ),
                      trailing: Icon(Icons.arrow_circle_right_outlined),
                    )
                  ],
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
                        "[Emergency] Earthquake",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text("Requestor Name: Juan Dela Cruz"),
                          Text("Contact Number: (+63) 912-1234-567"),
                          Text(
                              "Address: 112, Leon St., San Dionisio, Dasmariñas, Cavite"),
                          Text("Date Requested: June 3, 2024"),
                          Text("Date Resolved: JUne 12, 2025"),
                        ],
                      ),
                      trailing: Icon(Icons.arrow_circle_right_outlined),
                    )
                  ],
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
                        "[Emergency] Earthquake",
                        style: TextStyle(fontWeight: FontWeight.w900),
                      ),
                      subtitle: Column(
                        crossAxisAlignment: CrossAxisAlignment.start,
                        children: [
                          Text("Requestor Name: Juan Dela Cruz"),
                          Text("Contact Number: (+63) 912-1234-567"),
                          Text(
                              "Address: 112, Leon St., San Dionisio, Dasmariñas, Cavite"),
                          Text("Date Requested: June 3, 2024"),
                          Text("Date Resolved: JUne 12, 2025"),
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
