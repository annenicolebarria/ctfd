import 'package:flutter/material.dart';
import 'package:intl_phone_field/intl_phone_field.dart';

class RegistrationPage extends StatefulWidget {
  const RegistrationPage({super.key});

  @override
  State<RegistrationPage> createState() => _RegistrationPageState();
}

class _RegistrationPageState extends State<RegistrationPage> {
  @override
  Widget build(BuildContext context) {
    return Scaffold(
      body: Padding(
        padding: const EdgeInsets.all(10),
        child: ListView(
          children: <Widget>[
            Container(
              alignment: Alignment.center,
              padding: const EdgeInsets.only(top: 80.0, bottom: 20.0),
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
              alignment: Alignment.center,
              padding: const EdgeInsets.only(top: 20.0, bottom: 20.0),
              child: const Text(
                "Registration",
                textAlign: TextAlign.center,
                style: TextStyle(
                  fontSize: 20.0,
                  color: Colors.black54,
                  fontWeight: FontWeight.w500,
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
              child: const TextField(
                decoration: InputDecoration(
                  border: OutlineInputBorder(),
                  labelText: "First Name",
                  labelStyle: TextStyle(
                    fontSize: 18.0,
                  ),
                ),
              ),
            ),
            Container(
              padding:
                  const EdgeInsets.symmetric(vertical: 7.0, horizontal: 50.00),
              child: const TextField(
                decoration: InputDecoration(
                  border: OutlineInputBorder(),
                  labelText: "Last Name",
                  labelStyle: TextStyle(
                    fontSize: 18.0,
                  ),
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
              child: const TextField(
                decoration: InputDecoration(
                  border: OutlineInputBorder(),
                  labelText: "E-Mail Address",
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
                  child: const Text("Register"),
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
                    Navigator.pop(context);
                  },
                  style: ButtonStyle(
                    padding: WidgetStateProperty.all(
                      const EdgeInsets.symmetric(
                        vertical: 20.0,
                        horizontal: 50.0,
                      ),
                    ),
                  ),
                  child: const Text("Back to Login"),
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
