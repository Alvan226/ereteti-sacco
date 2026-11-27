# Lab 6 — My Answers

Name: ALVAN KIDAKI IRANGI
Admission number: 226549
1. Why does PHP check the member number again?

PHP checks the member number again because browser validation can be bypassed. For example, someone can disable JavaScript in their browser or send data directly to the PHP file. Server-side validation makes sure that only valid member numbers are accepted.

 2. What do the letters in `issd` stand for?

The letter `i` represents an integer, which is `$farmerId`. The two `s` letters represent strings, which are `$date` and `$session`, while `d` represents a double (decimal number), which is `$litres`. These letters tell PHP the data type of each value being sent to the database.

3. Why is Delete a form sent by POST, while Edit is a link?

Delete uses a POST form because it changes the database by removing a delivery record. Edit uses a link because it only opens a page where the user can view and change the delivery details. The actual update is then submitted through a form.

4. What happens when someone opens deliveries.php?date=' OR '1'='1?

The website treats the entered text as a date value instead of executing it as SQL code. The prepared statement keeps the SQL query separate from the user input. Therefore, the input cannot change the meaning of the SQL query, and no matching deliveries are displayed.