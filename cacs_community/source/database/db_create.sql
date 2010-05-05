CREATE TABLE authored (
        user_id INTEGER,
        content_id INTEGER,
        PRIMARY KEY (user_id, content_id),
        FOREIGN KEY (user_id) REFERENCES user(id),
        FOREIGN KEY (content_id) REFERENCES content(id)
);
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
CREATE TABLE closed_threads (
	content_id INTEGER,
	PRIMARY KEY (content_id),
	FOREIGN KEY (content_id) REFERENCES content(id)
);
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
CREATE TABLE content_category (
        content_id INTEGER,
        category_id INTEGER,
        PRIMARY KEY (content_id, category_id),
        FOREIGN KEY (content_id) REFERENCES content(id),
        FOREIGN KEY (category_id) REFERENCES category(id)
);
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
