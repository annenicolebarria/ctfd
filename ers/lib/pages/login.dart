import 'package:ers/pages/admin_dashboard_page.dart';
import 'package:ers/pages/brt_page.dart';
import 'package:ers/pages/registration.dart';
import 'package:ers/pages/resident_page.dart';
import 'package:flutter/material.dart';
import 'package:intl_phone_field/intl_phone_field.dart';

class MyLoginPage extends StatefulWidget {
  const MyLoginPage({super.key});

  @override
  State<MyLoginPage> createState() => _MyLoginPageState();
}

class _MyLoginPageState extends State<MyLoginPage> {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Padding(
        padding: const EdgeInsets.all(10),
        child: ListView(
          children: <Widget>[
            Container(
              alignment: Alignment.center,
              padding: const EdgeInsets.only(top: 30.0, bottom: 20.0),
              child: const Icon(
                Icons.emergency_share_outlined,
                size: 200.0,
              ),
            ),
            Container(
              alignment: Alignment.center,
              padding: const EdgeInsets.only(top: 20.0, bottom: 20.0),
              child: const Text(
                "DREAM: Disaster Response & Emergency Action Management",
                textAlign: TextAlign.center,
                style: TextStyle(
                  fontSize: 30.0,
                  color: Colors.black54,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
              child: const IntlPhoneField(
                decoration: InputDecoration(
                  border: OutlineInputBorder(),
                ),
                initialCountryCode: 'PH',
                keyboardType: TextInputType.phone,
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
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
                  child: const Text("Request OTP"),
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
              child: const TextField(
                decoration: InputDecoration(
                  border: OutlineInputBorder(),
                  labelText: "Enter OTP",
                  labelStyle: TextStyle(
                    fontSize: 18.0,
                  ),
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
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
                  child: const Text("Log In"),
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
              child: SizedBox(
                child: ElevatedButton(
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
                  style: ButtonStyle(
                    padding: WidgetStateProperty.all(
                      const EdgeInsets.symmetric(
                        vertical: 20.0,
                        horizontal: 50.0,
                      ),
                    ),
                  ),
                  child: const Text("Log In as Resident (For Test Only)"),
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
              child: SizedBox(
                child: ElevatedButton(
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
                  style: ButtonStyle(
                    padding: WidgetStateProperty.all(
                      const EdgeInsets.symmetric(
                        vertical: 20.0,
                        horizontal: 50.0,
                      ),
                    ),
                  ),
                  child: const Text("Log In as BRT (For Test Only)"),
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
              child: SizedBox(
                child: ElevatedButton(
                  onPressed: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) {
                          return const AdminDashboardPage();
                        },
                      ),
                    );
                  },
                  style: ButtonStyle(
                    padding: WidgetStateProperty.all(
                      const EdgeInsets.symmetric(
                        vertical: 20.0,
                        horizontal: 50.0,
                      ),
                    ),
                  ),
                  child: const Text("Log In as Admin (For Test Only)"),
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 150.00),
              child: const Divider(),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
              child: SizedBox(
                child: ElevatedButton(
                  onPressed: () {
                    Navigator.push(
                      context,
                      MaterialPageRoute(
                        builder: (context) {
                          return const RegistrationPage();
                        },
                      ),
                    );
                  },
                  style: ButtonStyle(
                    padding: WidgetStateProperty.all(
                      const EdgeInsets.symmetric(
                        vertical: 20.0,
                        horizontal: 50.0,
                      ),
                    ),
                  ),
                  child: const Text("Create an Account"),
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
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
                  child: const Text("Forgot Password"),
                ),
              ),
            ),
          ],
        ),
      ),
    );
  }
}
