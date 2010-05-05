BEGIN TRANSACTION;
CREATE TABLE authored (
        user_id INTEGER,
        content_id INTEGER,
        PRIMARY KEY (user_id, content_id),
        FOREIGN KEY (user_id) REFERENCES user(id),
        FOREIGN KEY (content_id) REFERENCES content(id)
);
INSERT INTO "authored" VALUES(14,1);
INSERT INTO "authored" VALUES(14,2);
INSERT INTO "authored" VALUES(14,3);
INSERT INTO "authored" VALUES(15,4);
INSERT INTO "authored" VALUES(15,5);
INSERT INTO "authored" VALUES(15,6);
INSERT INTO "authored" VALUES(15,7);
INSERT INTO "authored" VALUES(15,8);
CREATE TABLE bookmarked (
        user_id INTEGER,
        content_id INTEGER,
        PRIMARY KEY (user_id, content_id),
        FOREIGN KEY (user_id) REFERENCES user(id),
        FOREIGN KEY (content_id) REFERENCES content(id)
);
CREATE TABLE category (
        id INTEGER PRIMARY KEY,
        name TEXT,
        parent_id INTEGER,
        FOREIGN KEY (parent_id) REFERENCES category(id)
);
INSERT INTO "category" VALUES(1,'Accounts',NULL);
INSERT INTO "category" VALUES(2,'Classes',NULL);
INSERT INTO "category" VALUES(3,'About CACS',NULL);
INSERT INTO "category" VALUES(4,'Lecture Series',NULL);
CREATE TABLE content (
        id INTEGER PRIMARY KEY,
        type TEXT,
        parent_id INTEGER,
        helpfulness INTEGER,
        create_date DATE,
        last_edit_date DATE,
        last_editor INTEGER,
        published BOOLEAN,
        title TEXT,
        tags TEXT,
        body TEXT,
        for_org TEXT,
        FOREIGN KEY (last_editor) REFERENCES user(id),
        FOREIGN KEY (for_org) REFERENCES organization(name),
        FOREIGN KEY (parent_id) REFERENCES content(id)
);
INSERT INTO "content" VALUES(1,'Question',NULL,0,'2010-04-01 17:48:44',NULL,NULL,1,'Personal web page','web page site','Where do I go to setup my personal web page for CACS? I''m not sure where I need to put the files (webserver???) or how I can get to the page from my browser. Thanks,

- Jimmy',NULL);
INSERT INTO "content" VALUES(2,'Question',NULL,0,'2010-04-01 17:50:34',NULL,NULL,1,'Which prof is good for cmps553?','cmps553','I''ve not heard anything about the profs for cmps553 and I was wondering if it would be better to take with Lakhotia or Reiners. Any suggestions?',NULL);
INSERT INTO "content" VALUES(3,'Question',NULL,0,'2010-04-01 17:52:26',NULL,NULL,1,'Why is my email address not hidden???','security','When I signed up to this website, I chose to keep my email address hidden, but I can still see it when I post to the forum? Help!!',NULL);
INSERT INTO "content" VALUES(4,'Comment',1,0,'2010-04-01 18:40:11',NULL,NULL,1,'RE:Personal web page',NULL,'Hi, I''m having the same problem, but I know to get to the page it is http://www.cacs.louisiana.edu/~<your clid>, but I''m not sure where to put the files like you.',NULL);
INSERT INTO "content" VALUES(5,'Comment',4,0,'2010-04-01 18:40:40',NULL,NULL,1,'RE:RE:Personal web page',NULL,'I meant to put http://www.cacs.louisiana.edu/~&lt;your clid&gt;',NULL);
INSERT INTO "content" VALUES(6,'Question',NULL,0,'2010-04-01 18:45:30',NULL,NULL,1,'Ranking of CACS','','Hi, I''d like to know what is the ranking of CACS in the nation to other graduate schools for computer science? 

How many masters and phd students do you graduate each year?',NULL);
INSERT INTO "content" VALUES(7,'Question',NULL,0,'2010-04-01 19:54:51',NULL,NULL,1,'Upcoming lecturers','','Where can I found out about the upcoming lecture series and who the lecturers are?',NULL);
INSERT INTO "content" VALUES(8,'Comment',7,0,'2010-04-01 19:56:36',NULL,NULL,1,'RE:Upcoming lecturers',NULL,'And also are the lectures open to the public?',NULL);
CREATE TABLE content_category (
        content_id INTEGER,
        category_id INTEGER,
        PRIMARY KEY (content_id, category_id),
        FOREIGN KEY (content_id) REFERENCES content(id),
        FOREIGN KEY (category_id) REFERENCES category(id)
);
INSERT INTO "content_category" VALUES(1,1);
INSERT INTO "content_category" VALUES(2,2);
INSERT INTO "content_category" VALUES(3,1);
INSERT INTO "content_category" VALUES(6,3);
INSERT INTO "content_category" VALUES(7,4);
CREATE TABLE courses (
        id TEXT PRIMARY KEY,
        name TEXT
);
CREATE TABLE forum_content (
        root_id INTEGER,
        content_id INTEGER,
        PRIMARY KEY (root_id, content_id)
        FOREIGN KEY (root_id) REFERENCES content(id),
        FOREIGN KEY (content_id) REFERENCES content(id)
);
INSERT INTO "forum_content" VALUES(1,4);
INSERT INTO "forum_content" VALUES(1,5);
INSERT INTO "forum_content" VALUES(7,8);
CREATE TABLE organization (
        name TEXT PRIMARY KEY,
        description TEXT,
        tags TEXT
);
CREATE TABLE read (
        user_id INTEGER,
        content_id INTEGER,
        read_date DATE,
        PRIMARY KEY (user_id, content_id, read_date),
        FOREIGN KEY (user_id) REFERENCES user(id),
        FOREIGN KEY (content_id) REFERENCES content(id)
);
INSERT INTO "read" VALUES(14,1,'2010-04-01 17:51:15');
INSERT INTO "read" VALUES(15,1,'2010-04-01 18:39:21');
INSERT INTO "read" VALUES(15,1,'2010-04-01 18:40:12');
INSERT INTO "read" VALUES(15,1,'2010-04-01 18:40:41');
INSERT INTO "read" VALUES(15,6,'2010-04-01 18:45:33');
INSERT INTO "read" VALUES(15,7,'2010-04-01 19:54:55');
INSERT INTO "read" VALUES(15,7,'2010-04-01 19:56:08');
INSERT INTO "read" VALUES(15,7,'2010-04-01 19:56:36');
CREATE TABLE summary (
        content_id INTEGER PRIMARY KEY,
        summary TEXT,
        FOREIGN KEY (content_id) REFERENCES content(id)
);
CREATE TABLE user (
        id INTEGER PRIMARY KEY,
        firstname TEXT,
        lastname TEXT,
        email TEXT,
        password TEXT,
        status TEXT,
        hash TEXT,
        salt VARCHAR(9),
        type TEXT,
        authority TEXT,
        alt_email TEXT,
        phone TEXT,
        aliases TEXT,
        helpfulness INTEGER,
        num_posts INTEGER,
        show_email BOOLEAN,
        notify BOOLEAN,
        last_login DATE,
        creation_date DATE
);
INSERT INTO "user" VALUES(7,'User7','Lastname7','user7@cc.com','9c6e1d77f5c51af9c3068b0f668e62fb4a17fe23','Registered',' ','e2929ec45','Student','None',' ',' ',' ',13,1,0,0,NULL,'2010-04-01 18:33:50');
INSERT INTO "user" VALUES(8,'User','Gmail','user@gmail.com','af1b5e0c55cdb4756b7adb1073b4a6ae103d0a56','Registered','','b679fa84a','Student','None','','','',5,1,0,1,'2010-03-21 16:40:43','2010-04-01 18:33:50');
INSERT INTO "user" VALUES(9,'Admin','GMail','admin@gmail.com','645a0574aba630feca51c2800def2bf024c0cf54','Registered','','c2c858e67','Faculty','SuperMod','','','',0,2,0,1,'2010-03-16 21:23:11','2010-04-01 18:33:50');
INSERT INTO "user" VALUES(10,'Mark','McKelvy','jmm0468@louisiana.edu','9c6e1d77f5c51af9c3068b0f668e62fb4a17fe23','Approved','','e2929ec45','Student','Moderator','','','',0,3,0,1,'2010-04-01 19:29:56','2010-04-01 18:33:50');
INSERT INTO "user" VALUES(11,'Kevin','Suir','kevin.suir@example.com','9c6e1d77f5c51af9c3068b0f668e62fb4a17fe23','Registered','','e2929ec45','Student','None','','','',0,1,0,1,'2010-03-18 22:41:51','2010-04-01 18:33:50');
INSERT INTO "user" VALUES(12,'Charles','Ledoux','charles.ledoux@example.com','9c6e1d77f5c51af9c3068b0f668e62fb4a17fe23','Approved','','e2929ec45','Student','SuperMod','','','',0,1,0,1,'2010-03-23 15:06:03','2010-04-01 18:33:50');
INSERT INTO "user" VALUES(13,'Kyle','Nunez','kyle.nunez@example.com','9c6e1d77f5c51af9c3068b0f668e62fb4a17fe23','Registered','','e2929ec45','Student','None','','','',0,0,0,1,NULL,'2010-04-01 18:33:50');
INSERT INTO "user" VALUES(14,'Jimmy','Spaghetti','jmm0468@ull.edu','9c6e1d77f5c51af9c3068b0f668e62fb4a17fe23','Registered','','e2929ec45','Student','None','','','',0,0,0,0,'2010-04-01 17:45:08','2010-04-01 17:41:01');
INSERT INTO "user" VALUES(15,'Adam','Key','monkeyseemonkeydoo@guerrillamailblock.com','9c6e1d77f5c51af9c3068b0f668e62fb4a17fe23','Registered','','e2929ec45','Student','None','','','',0,2,0,0,'2010-04-01 19:53:18','2010-04-01 18:37:50');
CREATE TABLE user_course_with (
        user1_id INTEGER,
        user2_id INTEGER,
        course_id TEXT,
        PRIMARY KEY (user1_id, user2_id, course_id),
        FOREIGN KEY (user1_id) REFERENCES user(id),
        FOREIGN KEY (user2_id) REFERENCES user(id),
        FOREIGN KEY (course_id) REFERENCES courses(id)
);
CREATE TABLE user_courses (
        user_id INTEGER,
        course_id TEXT,
        PRIMARY KEY (user_id, course_id),
        FOREIGN KEY (user_id) REFERENCES user(id),
        FOREIGN KEY (course_id) REFERENCES courses(id)
);
CREATE TABLE user_education (
        user_id INTEGER PRIMARY KEY,
        grad_date DATE,
        degree TEXT,
        institution TEXT,
        description TEXT,
        FOREIGN KEY (user_id) REFERENCES user(id)
);
CREATE TABLE user_employment (
        user_id INTEGER PRIMARY KEY,
        start_date DATE,
        end_date DATE,
        company TEXT,
        title TEXT,
        description TEXT,
        FOREIGN KEY (user_id) REFERENCES user(id)
);
CREATE TABLE user_likes_content (
        user_id INTEGER,
        content_id INTEGER,
        likes BOOLEAN,
        PRIMARY KEY (user_id, content_id),
        FOREIGN KEY (user_id) REFERENCES user(id),
        FOREIGN KEY (content_id) REFERENCES content(id)
);
CREATE TABLE user_rates_content (
        user_id INTEGER,
        content_id INTEGER,
        PRIMARY KEY (user_id, content_id),
        FOREIGN KEY (user_id) REFERENCES user(id),
        FOREIGN KEY (content_id) REFERENCES content(id)
);
CREATE TABLE user_rates_user (
        rater_id INTEGER,
        rated_id INTEGER,
        PRIMARY KEY (rater_id, rated_id),
        FOREIGN KEY (rater_id) REFERENCES user(id),
        FOREIGN KEY (rated_id) REFERENCES user(id)
);
CREATE TABLE user_organizations (
        user_id INTEGER,
        org_name TEXT,
        PRIMARY KEY (user_id, org_name),
        FOREIGN KEY (user_id) REFERENCES user(id),
        FOREIGN KEY (org_name) REFERENCES organization(name)
);
CREATE TABLE user_profile (
        user_id INTEGER PRIMARY KEY,
        city TEXT,
        state TEXT,
        country TEXT,
        interests TEXT,
        research_interests TEXT,
        url TEXT,
        birthdate DATE,
        first_year_cacs INTEGER,
        about TEXT,
        future_plans TEXT,
        office_hours TEXT,
        FOREIGN KEY (user_id) REFERENCES user(id)
);
CREATE TABLE user_publications (
        user_id INTEGER PRIMARY KEY,
        title TEXT,
        pub_date DATE,
        description TEXT,
        FOREIGN KEY (user_id) REFERENCES user(id)
);
CREATE TABLE user_student_profile (
        user_id INTEGER PRIMARY KEY,
        degree TEXT,
        grad_year INTEGER,
        advisor TEXT,
        FOREIGN KEY (user_id) REFERENCES user(id)
);
CREATE TABLE user_subscribes_content (
        user_id INTEGER,
        content_id INTEGER,
        PRIMARY KEY (user_id, content_id),
        FOREIGN KEY (user_id) REFERENCES user(id),
        FOREIGN KEY (content_id) REFERENCES content(id)
);
INSERT INTO "user_subscribes_content" VALUES(15,1);
INSERT INTO "user_subscribes_content" VALUES(15,7);
CREATE TABLE user_subscribes_org (
        subscriber INTEGER,
        org_name TEXT,
        PRIMARY KEY (subscriber, org_name),
        FOREIGN KEY (subscriber) REFERENCES user(id),
        FOREIGN KEY (org_name) REFERENCES organization(name)
);
CREATE TABLE user_subscribes_user (
        subscriber INTEGER,
        subscribee INTEGER,
        PRIMARY KEY (subscriber, subscribee),
        FOREIGN KEY (subscriber) REFERENCES user(id),
        FOREIGN KEY (subscribee) REFERENCES user(id)
);
CREATE TABLE closed_threads (
	content_id INTEGER,
	PRIMARY KEY (content_id),
	FOREIGN KEY (content_id) REFERENCES content(id)
);
CREATE TRIGGER insert_content_creation_date AFTER INSERT ON content
BEGIN
   UPDATE content SET create_date = DATETIME('NOW')  WHERE rowid = new.rowid;
END;
CREATE TRIGGER insert_read_date AFTER INSERT ON read
BEGIN
	UPDATE read SET read_date = DATETIME('NOW') WHERE rowid = new.rowid;
END;
CREATE TRIGGER insert_user_creation_date AFTER INSERT ON user
BEGIN
   UPDATE user SET creation_date = DATETIME('NOW')  WHERE rowid = new.rowid;
END;
COMMIT;
