INSERT INTO user VALUES(1,'User1','Lastname1','user1@cc.com','9c6e1d77f5c51af9c3068b0f668e62fb4a17fe23','Registered',' ','e2929ec45','Faculty','None',' ',' ',' ',2,5,1,0,NULL,'2010-03-15 22:25:54');
INSERT INTO user VALUES(2,'User2','Lastname2','user2@cc.com','9c6e1d77f5c51af9c3068b0f668e62fb4a17fe23','Registered',' ','e2929ec45','Student','None',' ',' ',' ',3,4,1,0,NULL,'2010-03-15 22:25:54');

INSERT INTO authored VALUES(1,1);
INSERT INTO authored VALUES(2,2);
INSERT INTO authored VALUES(2,3);
INSERT INTO authored VALUES(2,4);

INSERT INTO content_category VALUES(1,1);

INSERT INTO content VALUES(1,'Question',NULL,0,'2010-03-23 15:05:31',NULL,NULL,1,'TestThreadView Thread','test thread view','This is a thread to test the thread view script.',NULL);
INSERT INTO content VALUES(2,'Comment',1,0,'2010-03-23 15:06:23',NULL,NULL,1,'TestThreadView Reply 1',NULL,'This is the body of reply 1',NULL);
INSERT INTO content VALUES(3,'Comment',2,0,'2010-03-23 15:07:00',NULL,NULL,1,'TestThreadView Reply 2',NULL,'This reply is nested in the first reply',NULL);
INSERT INTO content VALUES(4,'Comment',1,0,'2010-03-23 15:07:23',NULL,NULL,1,'TestThreadView Reply 3',NULL,'This is a reply to the top thread as well',NULL);

INSERT INTO forum_content VALUES(1,2);
INSERT INTO forum_content VALUES(1,3);
INSERT INTO forum_content VALUES(1,4);