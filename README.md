# Principles of Software Methodology (CMPS 553) Class Projects

## About

Class projects and files for Principles of Software Methodology (CMPS 553) in the Spring of 2010.

## Context

The class used Greenspun's *Software Engineering for Internet Applications*. The assignments are PHP web pages with SQLite databases. Each PHP page has a "view source" button. The term project was an online community for CACS students, written by team A.

| Folder | Contents |
|---|---|
| [assn1](#assn1) | PHP basics: an "Add" form and a divide-by-zero page |
| [assn2](#assn2) | Quotations database, XML import and export, and a book price search |
| [cacs_community](#cacs-community) | Team term project: the CACS community site, its design documents, and usability tests |
| [sqlite_example](#class-examples) | Class example: SQLite with PHP (see [Credits](#credits)) |
| [webscraping](#class-examples) | Class examples: web scraping with PHP (see [Credits](#credits)) |

All of the code needs PHP with the PDO SQLite driver and a web server. The web server must be able to write to the database files.

## [assn1](assn1)

- [index.php](assn1/index.php): a form that adds two numbers. The result also adds the fraction of the current second, rounded to one decimal place, so the sum is not exact.
- [divide.php](assn1/divide.php): divides 5 by zero.
- [showsource_inc.php](assn1/showsource_inc.php) and [source.php](assn1/source.php): the "view source" button and the page that shows the source of a script.

## [assn2](assn2)

- [quotations.php](assn2/quotations.php): shows the quotations in the database. The user can add, sort, search, and hide quotations.
- [quotations-xml.php](assn2/quotations-xml.php): returns the quotations as an XML document (MIME type `application/xml`).
- [quotations-import.php](assn2/quotations-import.php): imports quotations from an XML document at a given URL. [test.xml](assn2/test.xml) is a sample document.
- [search.php](assn2/search.php): searches the authors and the quotations.
- [book_query.php](assn2/book_query.php): finds the price and availability of a book by ISBN at Barnes & Noble and Powell's. It finds the data in the vendors' web pages with regular expressions written for the pages of 2010.
- [dbinfo.php](assn2/dbinfo.php): a database class. [common.php](assn2/common.php), [list_common.php](assn2/list_common.php) and [table_common.php](assn2/table_common.php) have HTML helper functions.
- [createdb](assn2/createdb) creates the `quotations` table. [mydb](assn2/mydb) is the SQLite database with sample data.

## [CACS community](cacs_community)

Team A (Mark McKelvy, Charles LeDoux, Kevin Suir, and Kyle Nunez) made a community site for students of the Center for Advanced Computer Studies (CACS). It has user accounts, a forum, and user profiles. The `@author` tags in the source files show who wrote each file or function.

### Design documents

The team wrote one document for each part of the project, in [cacs_community/doc](cacs_community/doc):

- [P#1](cacs_community/doc/p1) ([assignment](cacs_community/doc/p1/assignment.pdf), [report](cacs_community/doc/p1/p1.pdf)): the community, its user classes, and usage scenarios, from the exercises in the Planning chapter of the book ([planning.pdf](cacs_community/doc/p1/planning.pdf)). The report has the team's time sheet. My usage scenario for a prospective student: [PDF](cacs_community/doc/p1/prospective%20student%20usage%20scenario.pdf), [ODT](cacs_community/doc/p1/prospective%20student%20usage%20scenario.odt).
- [P#2](cacs_community/doc/p2) ([PDF](cacs_community/doc/p2/p2.pdf), [ODT](cacs_community/doc/p2/p2.odt)): the offline alternatives to the site and why an online community is better.
- [P#3](cacs_community/doc/p3): the user database. Each member wrote a design ([mine](cacs_community/doc/p3/databases.pdf), [Charles LeDoux's](cacs_community/doc/p3/charles_hmwk3_stage1.pdf), [Kevin Suir's](cacs_community/doc/p3/kevin_userdatabase.pdf)), and the team combined them in [p3.pdf](cacs_community/doc/p3/p3.pdf).
- [P#4](cacs_community/doc/p4) ([assignment](cacs_community/doc/p4/assignment.txt)): the database schema as an ER diagram ([PDF](cacs_community/doc/p4/er_diagram.pdf), [Dia](cacs_community/doc/p4/er_diagram.dia)) and the SQL ([db.create](cacs_community/doc/p4/db.create)).
- [P#5](cacs_community/doc/p5) ([assignment](cacs_community/doc/p5/assignment.txt), [PDF](cacs_community/doc/p5/p5.pdf), [ODT](cacs_community/doc/p5/p5.odt)): answers to the security exercises of the User Registration chapter, for the registration and administration pages.
- Scans of the designs from class: [02-18](cacs_community/doc/scans_from_02-18) (database tables), [02-23](cacs_community/doc/scans_from_02-23) (login and administration page flow), [03-02](cacs_community/doc/scans_from_03-02) (coding conventions and documentation comments), and [03-04](cacs_community/doc/scans_from_03-04) (forum page flow).
- The final diagrams: [ER diagram](cacs_community/doc/er_diagram.jpg), [user login](cacs_community/doc/user_login.jpg), and [moderator home page](cacs_community/doc/moderator_login.jpg).

The PDF of the usage scenario is a later export of the ODT document.

### Site

The site is in [cacs_community/source](cacs_community/source):

- Accounts: [register.php](cacs_community/source/register.php) (registration with email confirmation), [login.php](cacs_community/source/login.php), [logout.php](cacs_community/source/logout.php), and [reset.php](cacs_community/source/reset.php) (password reset by email). The passwords are stored as salted SHA-1 hashes.
- Forum ([forum](cacs_community/source/forum)): categories, threads, and nested replies. Users can sort replies, mark a post as liked or disliked, and rate its helpfulness. Moderators can publish, unpublish, close, and delete threads. The forum has a search page.
- Users ([user](cacs_community/source/user)): profiles, a user search, and a page to change the user's data.
- Data access: [include/data-query.php](cacs_community/source/include/data-query.php), [forum/include/forum-data-query.php](cacs_community/source/forum/include/forum-data-query.php), and [user/include/user-data-query.php](cacs_community/source/user/include/user-data-query.php). [include/dbinfo.php](cacs_community/source/include/dbinfo.php) connects to the SQLite database with PDO.
- Database ([database](cacs_community/source/database)): the schema ([db_create.sql](cacs_community/source/database/db_create.sql), 26 tables and 3 triggers), test data ([db_populate.sql](cacs_community/source/database/db_populate.sql)), and the database files ([db.sq3](cacs_community/source/database/db.sq3), [testdb.sq3](cacs_community/source/database/testdb.sq3)).
- Tests: PHPUnit test suites in the `tests` folders of [include](cacs_community/source/include/tests), [forum](cacs_community/source/forum/tests), and [database](cacs_community/source/database/tests). [alltests.sh](cacs_community/source/alltests.sh) runs `phpunit` on each `alltests.php`.

Known limitations:

- The tests use the PHPUnit 3 API (`PHPUnit/Framework.php`, `PHPUnit_Framework_TestSuite`), which current versions of PHPUnit do not have.
- Registration and password reset send email with the PHP `mail()` function, so the server must be able to send mail.
- [set_permissions.sh](cacs_community/source/set_permissions.sh) makes the database folder writable by all users (mode 777).
- The PHP code does not use 11 of the 26 tables, for example `user_education`, `user_publications`, and `user_subscribes_org`.

The [API documentation](cacs_community/doc/API) was made from the documentation comments with phpDocumentor 1.4.3 ([cacsdoc.sh](cacs_community/doc/cacsdoc.sh)).

### Usability testing

The team tested the site with five participants ([usability-testing](cacs_community/doc/usability-testing)):

- [Instruction guide](cacs_community/doc/usability-testing/UseabilityTestingInstructionGuide.txt): the scenarios and the features to test (registering, logging in, sorting, replying, helpfulness, liking, search, starting a thread, and resetting a password).
- [Observer guide](cacs_community/doc/usability-testing/UseabilityTestingObserverGuide.txt) and the [observations](cacs_community/doc/usability-testing/Observations.pdf).
- Surveys: the [intro survey](cacs_community/doc/usability-testing/intro_survey.txt) ([answers](cacs_community/doc/usability-testing/IntroSurveys.pdf)) and the [follow-up questionnaire](cacs_community/doc/usability-testing/UseabilityTestingFollowupQuestionnaire.txt) ([answers](cacs_community/doc/usability-testing/ExitSurveys.pdf)).
- [SiteProblems.pdf](cacs_community/doc/usability-testing/SiteProblems.pdf): the problems found in the tests.

## Class examples

- [sqlite_example](sqlite_example): makes a SQLite database ([createdb](sqlite_example/createdb)) and reads it from PHP with PDO ([db.php](sqlite_example/db.php)).
- [webscraping](webscraping): read a web page with `file_get_contents` and find data in it with regular expressions ([ex1.php](webscraping/ex1.php) to [ex4.php](webscraping/ex4.php)), and show a file ([view.php](webscraping/view.php)).

## Credits

- The CACS community site and its documents are the work of team A: Mark McKelvy, Charles LeDoux, Kevin Suir, and Kyle Nunez. [charles_hmwk3_stage1.pdf](cacs_community/doc/p3/charles_hmwk3_stage1.pdf) is by Charles LeDoux, and [kevin_userdatabase.doc](cacs_community/doc/p3/kevin_userdatabase.doc) ([PDF](cacs_community/doc/p3/kevin_userdatabase.pdf)) is by Kevin Suir.
- [sqlite_example](sqlite_example) and [webscraping](webscraping) are class examples.
- [planning.pdf](cacs_community/doc/p1/planning.pdf) is the Planning chapter of *Software Engineering for Internet Applications* by Eve Andersson, Philip Greenspun, and Andrew Grumet. The assignments in [P#1](cacs_community/doc/p1/assignment.pdf), [P#4](cacs_community/doc/p4/assignment.txt), and [P#5](cacs_community/doc/p5/assignment.txt) are from the class.
- [csshover3.htc](cacs_community/source/include/css/csshover3.htc) is Whatever:hover 3.11 by Peter Nederlof, under the LGPL.
