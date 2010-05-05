/**
 * SQL file for ForumGetThreadCategoryTest in forum tests.
 * @author Charles LeDoux
 */

/* Categories */
INSERT INTO category VALUES(1,'Category1',NULL); --Top level category
INSERT INTO category VALUES(2,'Category1-1',1); -- First Level Subcategory
INSERT INTO category VALUES(3,'Category1-2',2); -- Second Level Subcategory
INSERT INTO category VALUES(4,'Category2',NULL); --Top level category
INSERT INTO category VALUES(5,'Category2-2',5); -- Second Level Subcategory
INSERT INTO category VALUES(6,'Category2-1',4); -- First Level Subcategory


/* Thread ids in categories. */
INSERT INTO content_category VALUES(1,1); -- Only in top level category
INSERT INTO content_category VALUES(2,1); -- In top and one sub
INSERT INTO content_category VALUES(2,2);
INSERT INTO content_category VALUES(3,1); -- In top and two sub
INSERT INTO content_category VALUES(3,2);
INSERT INTO content_category VALUES(3,3);
INSERT INTO content_category VALUES(4,2); -- In two sub, but no top
INSERT INTO content_category VALUES(4,3);
INSERT INTO content_category VALUES(5,4); -- In top and two sub, id order reversed
INSERT INTO content_category VALUES(5,5);
INSERT INTO content_category VALUES(5,6);



