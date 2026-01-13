CREATE DATABASE IF NOT EXISTS `barangay_db`;

USE `barangay_db`;

SET foreign_key_checks = 0;

DROP TABLE IF EXISTS `activity_log`;

CREATE TABLE `activity_log` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `message` varchar(255) NOT NULL DEFAULT 'none',
  `date` varchar(255) NOT NULL DEFAULT 'none',
  `status` varchar(255) NOT NULL DEFAULT 'none',
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1467 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `activity_log` VALUES (1250,"ADMIN: UPDATED OFFICIAL POSITION -  0401202511295839347 |  FROM CHAIRMANS TO CHAIRMAN","1-4-2025 1:05 PM","update"),
(1251,"ADMIN: DELETED POSITION -  77311317124789201092022180612765 | chairmans","1-4-2025 7:05 AM","delete"),
(1252,"ADMIN: ADDED RESIDENT - 23388956417195 |  Alexandra Kane Non commodi saepe se","1-4-2025 1:06 PM","create"),
(1253,"ADMIN: ADDED RESIDENT - 3188696235402 |  Alexandra Mooney In rem voluptatem E","1-4-2025 1:06 PM","create"),
(1254,"ADMIN: Admin Admin | LOGOUT","1-4-2025 7:07 AM","logout"),
(1255,"ADMIN: Admin Admin | LOGIN","1-4-2025 1:09 PM","login"),
(1256,"ADMIN: ADDED BLOTTER RECORD  -  3647560271426891 | Complainant - Alexandra Kane | Incident - Incident | Date Incident 2025-04-19T13:10 | Location Incident Location of Incident | Complainant Statement - Complainant Statement | Respondent - Respondent","1-4-2025 1:10 PM","delete"),
(1257,"ADMIN: ADDED BLOTTER RECORD  -  3647560271426891 | Person Involved - Alexandra Kane | Incident - Incident | Date Incident 2025-04-19T13:10 | Location Incident Location of Incident | Complainant Statement - Complainant Statement | Respondent - Respondent","1-4-2025 1:10 PM","delete"),
(1258,"ADMIN: ADDED BLOTTER RECORD  -  3647560271426891 | Person Not Resident - wq | Incident - Incident | Date Incident 2025-04-19T13:10 | Location Incident Location of Incident | Complainant Statement - ewqewq | Respondent - Respondent","1-4-2025 1:10 PM","delete"),
(1259,"ADMIN: ADDED BLOTTER RECORD  -  3647560271426891 | Complainant Not Resident - Complainant Not Resident | Incident - Incident | Date Incident 2025-04-19T13:10 | Location Incident Location of Incident | Complainant Statement - Complainant Statement | Respon","1-4-2025 1:10 PM","delete"),
(1260,"ADMIN: ADDED RESIDENT - 37404238492438 |  Miriam Frost Harum sit ut provide","1-4-2025 1:10 PM","create"),
(1261,"ADMIN: ADDED RESIDENT - 1086692484891 |  Jelani Ellison Dolorum qui qui id v","1-4-2025 1:11 PM","create"),
(1262,"ADMIN: ADDED RESIDENT - 12435095932673 |  Darrel Kline Quas perferendis aut","1-4-2025 1:11 PM","create"),
(1263,"ADMIN: ADDED RESIDENT - 34151365970057 |  Moana Burt Dolorum fugiat nisi","1-4-2025 1:11 PM","create"),
(1264,"ADMIN: ADDED OFFICIAL - 0401202513120186625 | KAGAWAD Branden Whitney Minim dolores velit | START 2021-12-17 END 1971-04-06","1-4-2025 1:12 PM","create"),
(1265,"ADMIN: Admin Admin | LOGOUT","1-4-2025 7:12 AM","logout"),
(1266,"ADMIN: Admin Admin | LOGIN","1-4-2025 1:15 PM","login"),
(1267,"RESIDENT: REGISTER RESIDENT - 16310306578873 |  Queen Dharyl Caporas ","20-9-2025 1:51 AM","create"),
(1268,"RESIDENT: Queen Dharyl Caporas | LOGOUT","19-9-2025 8:00 PM","logout"),
(1269,"RESIDENT: Queen Dharyl Caporas | LOGIN","20-9-2025 2:50 PM","login"),
(1270,"RESIDENT: Queen Dharyl Caporas | LOGOUT","20-9-2025 8:50 AM","logout"),
(1271,"RESIDENT: Queen Dharyl Caporas | LOGIN","20-9-2025 3:16 PM","login"),
(1272,"RESIDENT: Queen Dharyl Caporas | LOGOUT","20-9-2025 9:16 AM","logout"),
(1273,"RESIDENT: Queen Dharyl Caporas | LOGIN","30-9-2025 4:07 PM","login"),
(1274,"RESIDENT: Queen Dharyl Caporas | LOGOUT","30-9-2025 10:08 AM","logout"),
(1275,"RESIDENT: Queen Dharyl Caporas | LOGIN","2-10-2025 1:16 PM","login"),
(1276,"RESIDENT: Queen Dharyl Caporas | LOGOUT","2-10-2025 7:18 AM","logout"),
(1277,"RESIDENT: REGISTER RESIDENT - 16604213151261 |  Jeremiah Ortiz ","3-10-2025 10:45 PM","create"),
(1278,"RESIDENT: Jeremiah Ortiz | LOGIN","3-10-2025 10:45 PM","login"),
(1279,"RESIDENT: Jeremiah Ortiz | LOGOUT","3-10-2025 4:47 PM","logout"),
(1280,"RESIDENT: Jeremiah Ortiz | LOGIN","3-10-2025 11:43 PM","login"),
(1281,"RESIDENT: Jeremiah Ortiz | LOGOUT","3-10-2025 5:43 PM","logout"),
(1282,"RESIDENT: Jeremiah Ortiz | LOGIN","6-10-2025 7:16 PM","login"),
(1283,"RESIDENT - 16604213151261: Jeremiah Ortiz | REQUEST CERTIFICATE - BLOTTER","6-10-2025 7:23 PM","create"),
(1284,"RESIDENT - 16604213151261: Jeremiah Ortiz | REQUEST CERTIFICATE - CERTIFICATE","6-10-2025 7:24 PM","create"),
(1285,"RESIDENT: Jeremiah Ortiz | LOGIN","6-10-2025 8:58 PM","login"),
(1286,"RESIDENT: Jeremiah Ortiz | LOGOUT","6-10-2025 3:00 PM","logout"),
(1287,"RESIDENT: Jeremiah Ortiz | LOGIN","6-10-2025 9:14 PM","login"),
(1288,"RESIDENT: Jeremiah Ortiz | LOGIN","6-10-2025 9:29 PM","login"),
(1289,"RESIDENT: Jeremiah Ortiz | LOGOUT","6-10-2025 4:27 PM","logout"),
(1290,"RESIDENT: Jeremiah Ortiz | LOGIN","6-10-2025 10:28 PM","login"),
(1291,"RESIDENT: Jeremiah Ortiz | LOGOUT","6-10-2025 4:55 PM","logout"),
(1292,"RESIDENT: Jeremiah Ortiz | LOGIN","6-10-2025 10:57 PM","login"),
(1293,"RESIDENT: Jeremiah Ortiz | LOGOUT","6-10-2025 5:45 PM","logout"),
(1294,"RESIDENT: Jeremiah Ortiz | LOGIN","6-10-2025 11:46 PM","login"),
(1295,"RESIDENT: Jeremiah Ortiz | LOGIN","7-10-2025 2:01 PM","login"),
(1296,"RESIDENT: Jeremiah Ortiz - 16604213151261 | UPDATED RESIDENT MUNICIPALITY - 16604213151261 |  FROM Taguig TO taguig","7-10-2025 8:05 AM","update"),
(1297,"RESIDENT: Jeremiah Ortiz | LOGIN","7-10-2025 7:16 PM","login"),
(1298,"RESIDENT: Jeremiah Ortiz | LOGOUT","7-10-2025 1:17 PM","logout"),
(1299,"RESIDENT: Jeremiah Ortiz | LOGIN","7-10-2025 8:04 PM","login"),
(1300,"RESIDENT - 16604213151261: Jeremiah Ortiz | REQUEST CERTIFICATE - CERTIFICATE","7-10-2025 8:39 PM","create"),
(1301,"RESIDENT: Jeremiah Ortiz | LOGOUT","7-10-2025 2:43 PM","logout"),
(1302,"RESIDENT: Jeremiah Ortiz | LOGIN","7-10-2025 8:47 PM","login"),
(1303,"RESIDENT: Jeremiah Ortiz | LOGOUT","7-10-2025 2:50 PM","logout"),
(1304,"RESIDENT: Jeremiah Ortiz | LOGIN","7-10-2025 8:57 PM","login"),
(1305,"RESIDENT: Jeremiah Ortiz | LOGOUT","7-10-2025 2:59 PM","logout"),
(1306,"RESIDENT: Jeremiah Ortiz | LOGIN","7-10-2025 9:03 PM","login"),
(1307,"RESIDENT: Jeremiah Ortiz | LOGOUT","7-10-2025 3:03 PM","logout"),
(1308,"RESIDENT: Jeremiah Ortiz | LOGIN","7-10-2025 9:03 PM","login"),
(1309,"RESIDENT - 16604213151261: Jeremiah Ortiz | REQUEST CERTIFICATE - BLOTTER","7-10-2025 9:04 PM","create"),
(1310,"RESIDENT: Jeremiah Ortiz | LOGOUT","7-10-2025 3:05 PM","logout"),
(1311,"RESIDENT: Jeremiah Ortiz | LOGIN","7-10-2025 9:08 PM","login"),
(1312,"RESIDENT - 16604213151261: Jeremiah Ortiz | REQUEST CERTIFICATE - CERTIFICATE OF INDIGENCY","7-10-2025 9:09 PM","create"),
(1313,"RESIDENT: Jeremiah Ortiz | LOGOUT","7-10-2025 3:33 PM","logout"),
(1314,"ADMIN: Admin Admin | LOGIN","7-10-2025 9:45 PM","login"),
(1315,"ADMIN: ADDED OFFICIAL - 1007202521494164221 | CHAIRMAN Justine Maraon  | START 2025-09-12 END 2025-09-12","7-10-2025 9:49 PM","create"),
(1316,"ADMIN: Admin Admin | LOGIN","8-10-2025 2:01 AM","login"),
(1317,"ADMIN: Admin Admin | LOGIN","8-10-2025 11:46 AM","login"),
(1318,"ADMIN: Admin Admin | LOGIN","8-10-2025 10:15 PM","login"),
(1319,"RESIDENT: Jeremiah Ortiz | LOGIN","9-10-2025 9:35 PM","login"),
(1320,"RESIDENT: Jeremiah Ortiz | LOGOUT","9-10-2025 3:37 PM","logout"),
(1321,"ADMIN: Admin Admin | LOGIN","9-10-2025 9:38 PM","login"),
(1322,"ADMIN: RESIDENT REQUEST CERTIFICATE ACCEPTED - 16604213151261 | PURPOSE BLOTTER | MESSAGE none | DATE ISSUED 2025-10-09 | DATE EXPIRED 2026-10-09","9-10-2025 3:41 PM","updated"),
(1323,"ADMIN: Admin Admin | LOGOUT","9-10-2025 3:46 PM","logout"),
(1324,"RESIDENT: Jeremiah Ortiz | LOGIN","9-10-2025 9:46 PM","login"),
(1325,"RESIDENT: Jeremiah Ortiz | LOGOUT","9-10-2025 3:50 PM","logout"),
(1326,"ADMIN: Admin Admin | LOGIN","9-10-2025 9:57 PM","login"),
(1327,"ADMIN: Admin Admin | LOGOUT","9-10-2025 4:00 PM","logout"),
(1328,"ADMIN: Admin Admin | LOGIN","9-10-2025 10:02 PM","login"),
(1329,"ADMIN: ADDED OFFICIAL - 1009202522051687120 | KAGAWAD Jilian Nicole Lechuga  | START 2004-09-12 END 2026-09-12","9-10-2025 10:05 PM","create"),
(1330,"ADMIN: RESIDENT REQUEST CERTIFICATE ACCEPTED - 16604213151261 | PURPOSE CERTIFICATE OF INDIGENCY | MESSAGE none | DATE ISSUED 2025-01-12 | DATE EXPIRED 2026-02-12","9-10-2025 4:06 PM","updated"),
(1331,"ADMIN: Admin Admin | LOGOUT","9-10-2025 4:08 PM","logout"),
(1332,"RESIDENT: Jeremiah Ortiz | LOGIN","9-10-2025 10:08 PM","login"),
(1333,"RESIDENT: Jeremiah Ortiz | LOGOUT","9-10-2025 4:09 PM","logout"),
(1334,"ADMIN: Admin Admin | LOGIN","10-10-2025 2:02 PM","login"),
(1335,"ADMIN: Admin Admin | LOGOUT","10-10-2025 8:03 AM","logout"),
(1336,"RESIDENT: Jeremiah Ortiz | LOGIN","10-10-2025 2:03 PM","login"),
(1337,"RESIDENT: Jeremiah Ortiz | LOGOUT","10-10-2025 8:04 AM","logout"),
(1338,"ADMIN: Admin Admin | LOGIN","10-10-2025 2:24 PM","login"),
(1339,"ADMIN: Admin Admin | LOGOUT","10-10-2025 8:34 AM","logout"),
(1340,"RESIDENT: Jeremiah Ortiz | LOGIN","10-10-2025 2:36 PM","login"),
(1341,"RESIDENT: Jeremiah Ortiz | LOGOUT","10-10-2025 8:39 AM","logout"),
(1342,"ADMIN: Admin Admin | LOGIN","10-10-2025 2:40 PM","login"),
(1343,"ADMIN: Admin Admin | LOGIN","11-10-2025 9:27 PM","login"),
(1344,"RESIDENT: Queen Dharyl Caporas | LOGIN","12-10-2025 2:53 PM","login"),
(1345,"RESIDENT: Queen Dharyl Caporas | LOGOUT","12-10-2025 8:54 AM","logout"),
(1346,"ADMIN: Admin Admin | LOGIN","12-10-2025 4:26 PM","login"),
(1347,"ADMIN: Admin Admin | LOGIN","12-10-2025 10:33 PM","login"),
(1348,"ADMIN: Admin Admin | LOGIN","14-10-2025 1:26 PM","login"),
(1349,"ADMIN: Admin Admin | LOGIN","14-10-2025 9:07 PM","login"),
(1350,"ADMIN: UPDATED OFFICIAL STATUS  -  1009202522051687120 |  FROM ACTIVE TO INACTIVE","14-10-2025 3:19 PM","update"),
(1351,"ADMIN: UPDATED OFFICIAL STATUS  -  1009202522051687120 |  FROM INACTIVE TO ACTIVE","14-10-2025 3:19 PM","update"),
(1352,"ADMIN: Admin Admin | LOGIN","16-10-2025 10:48 AM","login"),
(1353,"ADMIN: Admin Admin | LOGOUT","16-10-2025 5:29 PM","logout"),
(1354,"RESIDENT: Queen Dharyl Caporas | LOGIN","16-10-2025 11:29 PM","login"),
(1355,"RESIDENT: Queen Dharyl Caporas | LOGOUT","16-10-2025 5:29 PM","logout"),
(1356,"RESIDENT: Queen Dharyl Caporas | LOGIN","16-10-2025 11:29 PM","login"),
(1357,"RESIDENT - 16310306578873: Queen Dharyl Caporas | REQUEST CERTIFICATE - BLOTTER","16-10-2025 11:29 PM","create"),
(1358,"RESIDENT: Queen Dharyl Caporas | LOGOUT","16-10-2025 5:30 PM","logout"),
(1359,"ADMIN: Admin Admin | LOGIN","16-10-2025 11:30 PM","login"),
(1360,"ADMIN: ADDED BLOTTER RECORD  -  3869709866326491 | Complainant - Queen Dharyl Caporas | Incident - ihaifh | Date Incident 2025-10-16T23:32 | Location Incident pateros | Complainant Statement - hqionfhoruqdkqfk | Respondent - ","16-10-2025 11:32 PM","delete"),
(1361,"ADMIN: ADDED BLOTTER RECORD  -  3869709866326491 | Person Involved - Queen Dharyl Caporas | Incident - ihaifh | Date Incident 2025-10-16T23:32 | Location Incident pateros | Complainant Statement - hqionfhoruqdkqfk | Respondent - ","16-10-2025 11:32 PM","delete"),
(1362,"ADMIN: ADDED BLOTTER RECORD  -  3869709866326491 | Person Not Resident -  | Incident - ihaifh | Date Incident 2025-10-16T23:32 | Location Incident pateros | Complainant Statement - abhiheaanfojhr | Respondent - ","16-10-2025 11:32 PM","delete"),
(1363,"ADMIN: ADDED BLOTTER RECORD  -  3869709866326491 | Complainant Not Resident -  | Incident - ihaifh | Date Incident 2025-10-16T23:32 | Location Incident pateros | Complainant Statement - hqionfhoruqdkqfk | Respondent - ","16-10-2025 11:32 PM","delete"),
(1364,"ADMIN: DELETED BLOTTER RECORD -  3869709866326491 | 2025-10-16T23:32 2025-10-16T23:32 pateros","16-10-2025 5:34 PM","delete"),
(1365,"ADMIN: Admin Admin | LOGIN","17-10-2025 10:08 PM","login"),
(1366,"RESIDENT: Queen Dharyl Caporas | LOGIN","20-10-2025 12:02 PM","login"),
(1367,"RESIDENT: Queen Dharyl Caporas | LOGOUT","20-10-2025 6:02 AM","logout"),
(1368,"ADMIN: Admin Admin | LOGIN","20-10-2025 12:02 PM","login"),
(1369,"ADMIN: Admin Admin | LOGIN","20-10-2025 12:24 PM","login"),
(1370,"ADMIN: Admin Admin | LOGIN","20-10-2025 3:45 PM","login"),
(1371,"ADMIN: Admin Admin | LOGOUT","20-10-2025 12:38 PM","logout"),
(1372,"ADMIN: Admin Admin | LOGIN","20-10-2025 7:22 PM","login"),
(1373,"ADMIN: Admin Admin | LOGOUT","20-10-2025 1:25 PM","logout"),
(1374,"ADMIN: Admin Admin | LOGIN","20-10-2025 7:27 PM","login"),
(1375,"ADMIN: Admin Admin | LOGOUT","20-10-2025 3:45 PM","logout"),
(1376,"OFFICIAL: Secretary Secretary | LOGIN","20-10-2025 9:45 PM","login"),
(1377,"OFFICIAL: Secretary Secretary | LOGOUT","20-10-2025 3:46 PM","logout"),
(1378,"ADMIN: Admin Admin | LOGIN","20-10-2025 9:46 PM","login"),
(1379,"ADMIN: Admin Admin | LOGIN","22-10-2025 8:12 PM","login"),
(1380,"ADMIN: Admin Admin | LOGIN","24-10-2025 4:47 PM","login"),
(1381,"ADMIN: Admin Admin | LOGOUT","24-10-2025 11:46 AM","logout"),
(1382,"RESIDENT: Queen Dharyl Caporas | LOGIN","24-10-2025 5:46 PM","login"),
(1383,"RESIDENT: Queen Dharyl Caporas | LOGOUT","24-10-2025 11:46 AM","logout"),
(1384,"ADMIN: Admin Admin | LOGIN","24-10-2025 5:47 PM","login"),
(1385,"ADMIN: Admin Admin | LOGOUT","24-10-2025 5:33 PM","logout"),
(1386,"RESIDENT: Queen Dharyl Caporas | LOGIN","24-10-2025 11:33 PM","login"),
(1387,"RESIDENT: Queen Dharyl Caporas - 16310306578873 | UPDATED RESIDENT FATHER NAME - 16310306578873 |  FROM JORGE TO RINO","24-10-2025 5:34 PM","update"),
(1388,"RESIDENT: Queen Dharyl Caporas - 16310306578873 | UPDATED RESIDENT MOTHER NAME - 16310306578873 |  FROM ROSANNA TO ANAMAE ","24-10-2025 5:34 PM","update"),
(1389,"RESIDENT: Queen Dharyl Caporas - 16310306578873 | UPDATED RESIDENT GUARDIAN - 16310306578873 |  FROM ROSANNA TO ANA MAE ","24-10-2025 5:34 PM","update"),
(1390,"RESIDENT: Queen Dharyl Caporas | LOGOUT","24-10-2025 5:34 PM","logout"),
(1391,"ADMIN: Admin Admin | LOGIN","24-10-2025 11:34 PM","login"),
(1392,"ADMIN: Admin Admin | LOGIN","28-10-2025 2:05 PM","login"),
(1393,"ADMIN: Admin Admin | LOGIN","28-10-2025 5:40 PM","login"),
(1394,"ADMIN: Admin Admin | LOGIN","28-10-2025 9:37 PM","login"),
(1395,"ADMIN: ADDED BLOTTER RECORD  -  4111238719682283 | Complainant - Queen Dharyl Caporas | Incident - BDFFBD | Date Incident 2025-10-08T22:20 | Location Incident AASVDFG | Complainant Statement - egsfaf | Respondent - sfsvsvd","28-10-2025 10:20 PM","delete"),
(1396,"ADMIN: ADDED BLOTTER RECORD  -  4111238719682283 | Person Involved - Queen Dharyl Caporas | Incident - BDFFBD | Date Incident 2025-10-08T22:20 | Location Incident AASVDFG | Complainant Statement - egsfaf | Respondent - sfsvsvd","28-10-2025 10:20 PM","delete"),
(1397,"ADMIN: ADDED BLOTTER RECORD  -  4111238719682283 | Person Not Resident - cvsvcsv | Incident - BDFFBD | Date Incident 2025-10-08T22:20 | Location Incident AASVDFG | Complainant Statement - bdsd xd | Respondent - sfsvsvd","28-10-2025 10:20 PM","delete"),
(1398,"ADMIN: ADDED BLOTTER RECORD  -  4111238719682283 | Complainant Not Resident - afwegg | Incident - BDFFBD | Date Incident 2025-10-08T22:20 | Location Incident AASVDFG | Complainant Statement - egsfaf | Respondent - sfsvsvd","28-10-2025 10:20 PM","delete"),
(1399,"ADMIN: DELETED BLOTTER RECORD -  4111238719682283 | 2025-10-08T22:20 2025-10-17T22:20 AASVDFG","28-10-2025 3:20 PM","delete"),
(1400,"ADMIN: Admin Admin | LOGIN","29-10-2025 5:47 PM","login"),
(1401,"ADMIN: Admin Admin | LOGIN","29-10-2025 7:08 PM","login"),
(1402,"ADMIN: Justine Maraon | LOGOUT","29-10-2025 12:17 PM","logout"),
(1403,"ADMIN: Justine Maraon | LOGIN","29-10-2025 7:17 PM","login"),
(1404,"ADMIN: Justine Maraon | LOGOUT","29-10-2025 12:20 PM","logout"),
(1405,"RESIDENT: Queen Dharyl Caporas | LOGIN","29-10-2025 7:21 PM","login"),
(1406,"RESIDENT: Queen Dharyl Caporas | LOGOUT","29-10-2025 3:02 PM","logout"),
(1407,"RESIDENT: Queen Dharyl Caporas | LOGIN","29-10-2025 10:02 PM","login"),
(1408,"RESIDENT: Queen Dharyl Caporas | LOGOUT","29-10-2025 3:04 PM","logout"),
(1409,"OFFICIAL: Secretary Secretary | LOGIN","29-10-2025 10:05 PM","login"),
(1410,"OFFICIAL: Secretary Secretary | LOGOUT","29-10-2025 4:08 PM","logout"),
(1411,"RESIDENT: Queen Dharyl Caporas | LOGIN","29-10-2025 11:08 PM","login"),
(1412,"RESIDENT: Queen Dharyl Caporas - 16310306578873 | UPDATED RESIDENT SUFFIX - 16310306578873 |  FROM  TO  Cagayan","29-10-2025 4:10 PM","update"),
(1413,"RESIDENT: Queen Dharyl Caporas - 16310306578873 | UPDATED RESIDENT MUNICIPALITY - 16310306578873 |  FROM  TO Taguig City","29-10-2025 4:10 PM","update"),
(1414,"RESIDENT: Queen Dharyl Caporas - 16310306578873 | UPDATED RESIDENT ZIP - 16310306578873 |  FROM  TO 1630","29-10-2025 4:10 PM","update"),
(1415,"RESIDENT: Queen Dharyl Caporas - 16310306578873 | UPDATED RESIDENT BARANGAY - 16310306578873 |  FROM  TO Western Bicutan","29-10-2025 4:10 PM","update"),
(1416,"RESIDENT: Queen Dharyl Caporas - 16310306578873 | UPDATED RESIDENT SUFFIX - 16310306578873 |  FROM  Cagayan TO ","29-10-2025 4:29 PM","update"),
(1417,"RESIDENT: Queen Dharyl Caporas | LOGOUT","29-10-2025 4:46 PM","logout"),
(1418,"RESIDENT: Queen Dharyl Caporas | LOGIN","29-10-2025 11:46 PM","login"),
(1419,"RESIDENT: Queen Dharyl Caporas | LOGOUT","29-10-2025 6:01 PM","logout"),
(1420,"RESIDENT: Queen Dharyl Caporas | LOGIN","30-10-2025 1:01 AM","login"),
(1421,"RESIDENT: Queen Dharyl Caporas | LOGOUT","29-10-2025 6:11 PM","logout"),
(1422,"RESIDENT: Queen Dharyl Caporas | LOGIN","30-10-2025 1:11 AM","login"),
(1423,"RESIDENT: Queen Dharyl Caporas | LOGOUT","29-10-2025 6:22 PM","logout"),
(1424,"ADMIN: Justine Maraon | LOGIN","30-10-2025 1:18 PM","login"),
(1425,"ADMIN: Justine Maraon | LOGOUT","30-10-2025 6:20 AM","logout"),
(1426,"RESIDENT: REGISTER RESIDENT - 57213679264341 |  Eunice Cuanico ","30-10-2025 1:25 PM","create"),
(1427,"RESIDENT: Eunice Cuanico | LOGIN","30-10-2025 1:26 PM","login"),
(1428,"RESIDENT - 57213679264341: Eunice Cuanico | REQUEST CERTIFICATE - CERTIFICATE OF INDIGENCY","30-10-2025 1:26 PM","create"),
(1429,"RESIDENT: Eunice Cuanico | LOGOUT","30-10-2025 6:26 AM","logout"),
(1430,"ADMIN: Justine Maraon | LOGIN","30-10-2025 1:27 PM","login"),
(1431,"ADMIN: RESIDENT REQUEST CERTIFICATE ACCEPTED - 57213679264341 | PURPOSE CERTIFICATE OF INDIGENCY | MESSAGE none | DATE ISSUED 2025-10-25 | DATE EXPIRED 2025-10-30","30-10-2025 6:27 AM","updated"),
(1432,"ADMIN: Justine Maraon | LOGOUT","30-10-2025 6:28 AM","logout"),
(1433,"RESIDENT: Eunice Cuanico | LOGIN","30-10-2025 1:28 PM","login"),
(1434,"RESIDENT: Eunice Cuanico | LOGOUT","30-10-2025 6:31 AM","logout"),
(1435,"ADMIN: Justine Maraon | LOGIN","30-10-2025 1:31 PM","login"),
(1436,"ADMIN: Justine Maraon | LOGOUT","30-10-2025 6:33 AM","logout"),
(1437,"RESIDENT: Eunice Cuanico | LOGIN","30-10-2025 1:33 PM","login"),
(1438,"RESIDENT: Eunice Cuanico | LOGOUT","30-10-2025 6:36 AM","logout"),
(1439,"RESIDENT: Queen Dharyl Caporas | LOGIN","30-10-2025 1:36 PM","login"),
(1440,"RESIDENT: Queen Dharyl Caporas | LOGOUT","30-10-2025 6:36 AM","logout"),
(1441,"RESIDENT: Queen Dharyl Caporas | LOGIN","30-10-2025 1:36 PM","login"),
(1442,"RESIDENT: Queen Dharyl Caporas | LOGOUT","30-10-2025 6:37 AM","logout"),
(1443,"RESIDENT: Jeremiah Ortiz | LOGIN","30-10-2025 1:37 PM","login"),
(1444,"RESIDENT: Jeremiah Ortiz | LOGOUT","30-10-2025 6:38 AM","logout"),
(1445,"ADMIN: Justine Maraon | LOGIN","30-10-2025 1:38 PM","login"),
(1446,"ADMIN: Justine Maraon | LOGOUT","30-10-2025 6:41 AM","logout"),
(1447,"RESIDENT: Eunice Cuanico | LOGIN","30-10-2025 1:41 PM","login"),
(1448,"RESIDENT: Eunice Cuanico | LOGOUT","30-10-2025 6:42 AM","logout"),
(1449,"ADMIN: Justine Maraon | LOGIN","30-10-2025 1:42 PM","login"),
(1450,"ADMIN: Justine Maraon | LOGOUT","30-10-2025 6:46 AM","logout"),
(1451,"RESIDENT: Eunice Cuanico | LOGIN","30-10-2025 1:46 PM","login"),
(1452,"RESIDENT - 57213679264341: Eunice Cuanico | REQUEST CERTIFICATE - CERTIFICATE OF INDIGENCY","30-10-2025 1:46 PM","create"),
(1453,"RESIDENT: Eunice Cuanico | LOGOUT","30-10-2025 6:46 AM","logout"),
(1454,"ADMIN: Justine Maraon | LOGIN","30-10-2025 1:46 PM","login"),
(1455,"ADMIN: RESIDENT REQUEST CERTIFICATE ACCEPTED - 57213679264341 | PURPOSE CERTIFICATE OF INDIGENCY | MESSAGE none | DATE ISSUED 2025-10-30 | DATE EXPIRED 2026-12-30","30-10-2025 6:47 AM","updated"),
(1456,"ADMIN: Justine Maraon | LOGOUT","30-10-2025 6:47 AM","logout"),
(1457,"RESIDENT: Eunice Cuanico | LOGIN","30-10-2025 1:47 PM","login"),
(1458,"RESIDENT: Eunice Cuanico | LOGIN","30-10-2025 1:50 PM","login"),
(1459,"RESIDENT: Eunice Cuanico | LOGOUT","30-10-2025 7:07 AM","logout"),
(1460,"RESIDENT: Eunice Cuanico | LOGIN","30-10-2025 2:28 PM","login"),
(1461,"RESIDENT: Eunice Cuanico | LOGOUT","30-10-2025 7:29 AM","logout"),
(1462,"ADMIN: Justine Maraon | LOGIN","30-10-2025 2:29 PM","login"),
(1463,"RESIDENT: Eunice Cuanico | LOGIN","30-10-2025 9:55 PM","login"),
(1464,"RESIDENT: Eunice Cuanico | LOGOUT","30-10-2025 2:56 PM","logout"),
(1465,"ADMIN: Justine Maraon | LOGIN","30-10-2025 9:56 PM","login"),
(1466,"ADMIN: ADDED OFFICIAL - 103020252200524500 | KAGAWAD Denise  Simsuangco  | START 2025-10-30 END 2026-10-30","30-10-2025 10:00 PM","create");


DROP TABLE IF EXISTS `backup`;

CREATE TABLE `backup` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `path` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=175 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `backup` VALUES (174,"BackupFile-10302025_150302.sql");


DROP TABLE IF EXISTS `barangay_information`;

CREATE TABLE `barangay_information` (
  `id` varchar(255) NOT NULL,
  `barangay` varchar(255) NOT NULL DEFAULT 'none',
  `zone` varchar(255) NOT NULL DEFAULT 'none',
  `district` varchar(255) NOT NULL DEFAULT 'none',
  `address` varchar(69) NOT NULL DEFAULT 'none',
  `postal_address` varchar(255) NOT NULL DEFAULT 'none',
  `image` varchar(255) NOT NULL DEFAULT 'none',
  `image_path` varchar(255) NOT NULL DEFAULT 'none',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `barangay_information` VALUES (32432432432432432,"Buting","NO. 5 E. Mendoza Street","1st","Pasig",1609,"165897181867eb5acf2e8c4.jpg","../assets/dist/img/165897181867eb5acf2e8c4.jpg");


DROP TABLE IF EXISTS `blotter_complainant`;

CREATE TABLE `blotter_complainant` (
  `id` varchar(255) NOT NULL,
  `blotter_main` varchar(255) NOT NULL,
  `complainant_id` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `blotter_info`;

CREATE TABLE `blotter_info` (
  `id` varchar(255) NOT NULL,
  `blotter_main_id` varchar(255) NOT NULL,
  `blotter_person_id` varchar(255) NOT NULL,
  `blotter_complainant_id` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `blotter_record`;

CREATE TABLE `blotter_record` (
  `blotter_id` varchar(255) NOT NULL,
  `complainant_not_residence` varchar(255) NOT NULL DEFAULT 'none',
  `statement` varchar(255) NOT NULL DEFAULT 'none',
  `respodent` varchar(255) NOT NULL DEFAULT 'none',
  `involved_not_resident` varchar(255) NOT NULL DEFAULT 'none',
  `statement_person` varchar(255) NOT NULL DEFAULT 'none',
  `date_incident` varchar(255) NOT NULL DEFAULT 'none',
  `date_reported` varchar(255) NOT NULL DEFAULT 'none',
  `type_of_incident` varchar(255) NOT NULL DEFAULT 'none',
  `location_incident` varchar(255) NOT NULL DEFAULT 'none',
  `status` varchar(69) NOT NULL DEFAULT 'none',
  `remarks` varchar(69) NOT NULL DEFAULT 'none',
  `date_added` varchar(255) NOT NULL DEFAULT 'none',
  PRIMARY KEY (`blotter_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `blotter_status`;

CREATE TABLE `blotter_status` (
  `blotter_id` varchar(255) NOT NULL,
  `blotter_main` varchar(255) NOT NULL,
  `person_id` varchar(255) NOT NULL,
  PRIMARY KEY (`blotter_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `carousel`;

CREATE TABLE `carousel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `banner_title` varchar(255) NOT NULL,
  `banner_image` varchar(255) NOT NULL,
  `banner_image_path` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `certificate`;

CREATE TABLE `certificate` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `certificate_id` varchar(255) NOT NULL,
  `residence_id` varchar(255) NOT NULL,
  `certificate` varchar(255) NOT NULL,
  `ctc` varchar(255) NOT NULL,
  `issued_at` varchar(255) NOT NULL,
  `or_no` varchar(255) NOT NULL,
  `business_name` varchar(255) NOT NULL,
  `purpose` varchar(255) NOT NULL,
  `control_no` varchar(255) NOT NULL,
  `created_at` varchar(255) NOT NULL,
  `expired_at` varchar(255) NOT NULL,
  PRIMARY KEY (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `certificate_request`;

CREATE TABLE `certificate_request` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `id` varchar(255) NOT NULL,
  `residence_id` varchar(255) NOT NULL,
  `certificate_type` varchar(255) NOT NULL DEFAULT 'none',
  `purpose` varchar(255) NOT NULL DEFAULT 'none',
  `message` varchar(255) NOT NULL DEFAULT 'none',
  `date_issued` varchar(255) NOT NULL DEFAULT 'none',
  `date_request` varchar(255) NOT NULL DEFAULT 'none',
  `date_expired` varchar(255) NOT NULL DEFAULT 'none',
  `status` varchar(255) NOT NULL DEFAULT 'none',
  UNIQUE KEY `a_i` (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=72 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `certificate_request` VALUES (64,"3906420271006202519232843652703390368e3a6b06a94d",16604213151261,"none","BLOTTER","none","2025-10-09","10/06/2025","2026-10-09","ACCEPTED"),
(65,"11941191810062025192400075148471694768e3a6d0125a2",16604213151261,"none","CERTIFICATE","none","","10/06/2025","","PENDING"),
(66,"187422222210072025203917700100737564368e509f5aaef9",16604213151261,"none","Certificate","none","","10/07/2025","","PENDING"),
(67,"1794381241007202521043077252101460168e50fdebca99",16604213151261,"none","Blotter","none","","10/07/2025","","PENDING"),
(68,"49405191410072025210929498211488101768e5110979cd8",16604213151261,"none","CERTIFICATE OF INDIGENCY","none","2025-01-12","10/07/2025","2026-02-12","ACCEPTED"),
(69,"123382140810162025232948819210729455468f10f6cc8134",16310306578873,"none","BLOTTER","none","","10/16/2025","","PENDING"),
(70,"20704640781030202513264259215331731916902f71290ac8",57213679264341,"none","CERTIFICATE OF INDIGENCY","none","2025-10-25","10/30/2025","2025-10-30","ACCEPTED"),
(71,"1695113407103020251346278807795908796902fbb3d70de",57213679264341,"none","CERTIFICATE OF INDIGENCY","none","2025-10-30","10/30/2025","2026-12-30","ACCEPTED");


DROP TABLE IF EXISTS `house_holds`;

CREATE TABLE `house_holds` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `house_hold_id` varchar(255) NOT NULL DEFAULT 'none',
  `hold_unique` varchar(255) NOT NULL,
  `purok_id` varchar(255) NOT NULL,
  `residence_id` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `middle_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `birth_date` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `educ_attainment` varchar(255) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `nawasa` varchar(255) NOT NULL,
  `water_pump` varchar(255) NOT NULL,
  `water_sealed` varchar(255) NOT NULL,
  `flush` varchar(255) NOT NULL,
  `religion` varchar(255) NOT NULL,
  `ethnicity` varchar(255) NOT NULL,
  `sangkap_seal` varchar(255) NOT NULL,
  `is_approved` varchar(255) NOT NULL,
  `is_resident` varchar(255) NOT NULL,
  PRIMARY KEY (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=125 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `house_holds` VALUES (119,765720104206,90635228440419,916259339179300507242022155033612,16455182440138," First name","Middle name","Last name","2022-10-08","Female","educ","Occupation","YES","YES","YES","YES","Religion","Ethnicity","YES","APPROVED","NO"),
(120,377220153950,90635228440419,916259339179300507242022155033612,16455182440138,"qe","qwe","qweqwe","2022-10-12","Male","qweqw","wqe","YES","YES","YES","YES","qwe","eqwe","YES","APPROVED","NO"),
(121,377220153950,90635228440419,916259339179300507242022155033612,16455182440138,"First Name","Middle Name","Last Name","2022-10-27","Male","qwewqe","Occupation","YES","YES","YES","NO","Religion","qwe","YES","APPROVED","YES"),
(122,530011579769,70838125253292,916259339179300507242022155033612,54278971251733," First name","Middle name","Last name","2022-10-08","Male","Educational Attainment","Occupation","YES","YES","YES","YES","Religion","Ethnicity","YES","PENDING","NO"),
(123,85351248693,70838125253292,916259339179300507242022155033612,54278971251733,"qwe","wqe","wqewqe","2022-10-15","Female","wqe","wqe","YES","YES","YES","YES","qwe","qwe","YES","PENDING","NO"),
(124,85351248693,70838125253292,916259339179300507242022155033612,54278971251733,"Eugine","Palce","ROsillon","1997-09-06","Male","Educational Attainment","Wala","YES","YES","YES","YES","Catholic","Ethnicity","YES","PENDING","YES");


DROP TABLE IF EXISTS `official_end_information`;

CREATE TABLE `official_end_information` (
  `official_id` varchar(255) NOT NULL,
  `first_name` varchar(69) NOT NULL DEFAULT 'none',
  `middle_name` varchar(69) NOT NULL DEFAULT 'none',
  `last_name` varchar(69) NOT NULL DEFAULT 'none',
  `suffix` varchar(69) NOT NULL DEFAULT 'none',
  `birth_date` varchar(69) NOT NULL DEFAULT 'none',
  `birth_place` varchar(69) NOT NULL DEFAULT 'none',
  `gender` varchar(69) NOT NULL DEFAULT 'none',
  `age` varchar(69) NOT NULL DEFAULT 'none',
  `civil_status` varchar(69) NOT NULL DEFAULT 'none',
  `religion` varchar(69) NOT NULL DEFAULT 'none',
  `nationality` varchar(69) NOT NULL DEFAULT 'none',
  `municipality` varchar(69) NOT NULL DEFAULT 'none',
  `zip` varchar(69) NOT NULL DEFAULT 'none',
  `barangay` varchar(69) NOT NULL DEFAULT 'none',
  `house_number` varchar(69) NOT NULL DEFAULT 'none',
  `street` varchar(69) NOT NULL DEFAULT 'none',
  `address` varchar(69) NOT NULL DEFAULT 'none',
  `email_address` varchar(69) NOT NULL DEFAULT 'none',
  `contact_number` varchar(69) NOT NULL DEFAULT 'none',
  `fathers_name` varchar(69) NOT NULL DEFAULT 'none',
  `mothers_name` varchar(69) NOT NULL DEFAULT 'none',
  `guardian` varchar(69) NOT NULL DEFAULT 'none',
  `guardian_contact` varchar(69) NOT NULL DEFAULT 'none',
  `image` varchar(255) NOT NULL DEFAULT 'none',
  `image_path` varchar(255) NOT NULL DEFAULT 'none',
  PRIMARY KEY (`official_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `official_end_status`;

CREATE TABLE `official_end_status` (
  `official_id` varchar(255) NOT NULL,
  `position` varchar(69) NOT NULL DEFAULT 'none',
  `purok_id` varchar(255) NOT NULL,
  `senior` varchar(69) NOT NULL DEFAULT 'none',
  `term_from` varchar(69) NOT NULL DEFAULT 'none',
  `term_to` varchar(69) NOT NULL DEFAULT 'none',
  `pwd` varchar(69) NOT NULL DEFAULT 'none',
  `pwd_info` varchar(255) NOT NULL DEFAULT 'none',
  `single_parent` varchar(69) NOT NULL DEFAULT 'none',
  `status` varchar(69) NOT NULL DEFAULT 'none',
  `voters` varchar(69) NOT NULL DEFAULT 'none',
  `date_deleted` varchar(69) NOT NULL DEFAULT 'none',
  PRIMARY KEY (`official_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



DROP TABLE IF EXISTS `official_information`;

CREATE TABLE `official_information` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `official_id` varchar(255) NOT NULL,
  `first_name` varchar(69) NOT NULL DEFAULT 'none',
  `middle_name` varchar(69) NOT NULL DEFAULT 'none',
  `last_name` varchar(69) NOT NULL DEFAULT 'none',
  `suffix` varchar(69) NOT NULL DEFAULT 'none',
  `birth_date` varchar(69) NOT NULL DEFAULT 'none',
  `birth_place` varchar(69) NOT NULL DEFAULT 'none',
  `gender` varchar(69) NOT NULL DEFAULT 'none',
  `age` varchar(69) NOT NULL DEFAULT 'none',
  `civil_status` varchar(69) NOT NULL DEFAULT 'none',
  `religion` varchar(69) NOT NULL DEFAULT 'none',
  `nationality` varchar(69) NOT NULL DEFAULT 'none',
  `municipality` varchar(69) NOT NULL DEFAULT 'none',
  `zip` varchar(69) NOT NULL DEFAULT 'none',
  `barangay` varchar(69) NOT NULL DEFAULT 'none',
  `house_number` varchar(69) NOT NULL DEFAULT 'none',
  `street` varchar(69) NOT NULL DEFAULT 'none',
  `address` varchar(69) NOT NULL DEFAULT 'none',
  `email_address` varchar(69) NOT NULL DEFAULT 'none',
  `contact_number` varchar(69) NOT NULL DEFAULT 'none',
  `fathers_name` varchar(69) NOT NULL DEFAULT 'none',
  `mothers_name` varchar(69) NOT NULL DEFAULT 'none',
  `guardian` varchar(69) NOT NULL DEFAULT 'none',
  `guardian_contact` varchar(69) NOT NULL DEFAULT 'none',
  `image` varchar(255) NOT NULL DEFAULT 'none',
  `image_path` varchar(255) NOT NULL DEFAULT 'none',
  UNIQUE KEY `a_i` (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=68 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `official_information` VALUES (65,1007202521494164221,"Justine","Dela Pena","Maraon","","2004-01-12","Taguig City","Female",21,"Single","BAC","Filipino","Taguig",947297,"Western Bicutan",08834,"pnr","903r","jmaraon500@gmail.com",09317624966,"","","","","",""),
(66,1009202522051687120,"Jilian Nicole","","Lechuga","","2005-09-04","pasig","Female",20,"Single","Catholic","Filipino","Paaig",1630,"San Juaquin",1111,"pnr","site","jiliannicole.12@gmail.com",09647384923,"","","","","",""),
(67,103020252200524500,"Denise ","","Simsuangco","","2025-10-30","Pateros","",0,"Single","Catholic","Filipino","Pasig",1609,"Buting",0604,123,"Buting","denise.simsuangco@gmail.com",09701185586,"Renaldo","Dorina","Dorina",0905477480,"","");


DROP TABLE IF EXISTS `official_status`;

CREATE TABLE `official_status` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `official_id` varchar(255) NOT NULL,
  `position` varchar(69) NOT NULL DEFAULT 'none',
  `purok_id` varchar(255) NOT NULL,
  `senior` varchar(69) NOT NULL DEFAULT 'none',
  `term_from` varchar(69) NOT NULL DEFAULT 'none',
  `term_to` varchar(69) NOT NULL DEFAULT 'none',
  `pwd` varchar(69) NOT NULL DEFAULT 'none',
  `pwd_info` varchar(255) NOT NULL DEFAULT 'none',
  `status` varchar(69) NOT NULL DEFAULT 'none',
  `voters` varchar(69) NOT NULL DEFAULT 'none',
  `single_parent` varchar(255) NOT NULL DEFAULT 'none',
  `date_added` varchar(69) NOT NULL DEFAULT 'none',
  `date_undeleted` varchar(255) NOT NULL DEFAULT 'none',
  UNIQUE KEY `a_i` (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `official_status` VALUES (59,1007202521494164221,619131249471207208162022141229307,"","NO","2025-09-12","2025-09-12","NO","","ACTIVE","YES","YES","10/07/2025 09:49 PM","none"),
(60,1009202522051687120,268778674891281501142022025704271,"","NO","2004-09-12","2026-09-12","NO","","ACTIVE","YES","NO","10/09/2025 10:05 PM","none"),
(61,103020252200524500,268778674891281501142022025704271,"","NO","2025-10-30","2026-10-30","NO","","ACTIVE","YES","NO","10/30/2025 10:00 PM","none");


DROP TABLE IF EXISTS `position`;

CREATE TABLE `position` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `position_id` varchar(255) NOT NULL,
  `position` varchar(69) NOT NULL DEFAULT 'none',
  `position_limit` varchar(69) NOT NULL DEFAULT 'none',
  `position_description` varchar(255) NOT NULL DEFAULT 'none',
  `color` varchar(255) NOT NULL DEFAULT 'none',
  UNIQUE KEY `a_i` (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `position` VALUES (20,268778674891281501142022025704271,"kagawad",7,"","#50d425"),
(21,811981911875128801142022163118246,"sk kagawad",7,"","#3bc173"),
(22,619131249471207208162022141229307,"chairman",1,"","#4fb42e");


DROP TABLE IF EXISTS `precint`;

CREATE TABLE `precint` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `precint_id` varchar(255) NOT NULL,
  `precint` varchar(255) NOT NULL,
  PRIMARY KEY (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `precint` VALUES (1,112430277815139107242022164651634,12313200),
(5,834679331034411909122022012433363,"Test 123");


DROP TABLE IF EXISTS `purok`;

CREATE TABLE `purok` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `purok_id` varchar(255) NOT NULL,
  `purok` varchar(255) NOT NULL,
  `leader` varchar(255) NOT NULL,
  PRIMARY KEY (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `purok` VALUES (2,916259339179300507242022155033612,"puirok","qweqwe"),
(5,74710938236700907272022172121040,"ewqe","wqewqeq");


DROP TABLE IF EXISTS `residence_information`;

CREATE TABLE `residence_information` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `residence_id` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL DEFAULT 'none',
  `middle_name` varchar(255) NOT NULL DEFAULT 'none',
  `last_name` varchar(255) NOT NULL DEFAULT 'none',
  `age` varchar(11) NOT NULL,
  `suffix` varchar(255) NOT NULL DEFAULT 'none',
  `alias` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL DEFAULT 'none',
  `civil_status` varchar(36) NOT NULL DEFAULT 'none',
  `religion` varchar(36) NOT NULL DEFAULT 'none',
  `nationality` varchar(255) NOT NULL DEFAULT 'none',
  `contact_number` varchar(69) NOT NULL DEFAULT 'none',
  `email_address` varchar(255) NOT NULL DEFAULT 'none',
  `address` varchar(255) NOT NULL DEFAULT 'none',
  `birth_date` varchar(255) NOT NULL DEFAULT 'none',
  `birth_place` varchar(255) NOT NULL DEFAULT 'none',
  `municipality` varchar(69) NOT NULL DEFAULT 'none',
  `zip` varchar(69) NOT NULL DEFAULT 'none',
  `barangay` varchar(69) NOT NULL DEFAULT 'none',
  `house_number` varchar(69) NOT NULL DEFAULT 'none',
  `street` varchar(69) NOT NULL DEFAULT 'none',
  `fathers_name` varchar(255) NOT NULL DEFAULT 'none',
  `mothers_name` varchar(255) NOT NULL DEFAULT 'none',
  `guardian` varchar(69) NOT NULL DEFAULT 'none',
  `guardian_contact` varchar(69) NOT NULL DEFAULT 'none',
  `occupation` varchar(255) NOT NULL,
  `employer_name` varchar(255) NOT NULL,
  `family_relation` varchar(255) NOT NULL,
  `national_number` varchar(255) NOT NULL,
  `sss_number` varchar(255) NOT NULL,
  `tin_number` varchar(255) NOT NULL,
  `gsis_number` varchar(255) NOT NULL,
  `pagibig_number` varchar(255) NOT NULL,
  `philhealth_number` varchar(255) NOT NULL,
  `bloodtype` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL DEFAULT 'none',
  `image_path` varchar(255) NOT NULL DEFAULT 'none',
  UNIQUE KEY `a_` (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=185 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `residence_information` VALUES (182,16310306578873,"Queen Dharyl","Dela Pena","Caporas",18,"","","Female","Single","BAC","Filipino",09701185586,"jeydierosas@gmail.com","fti compd","2007-09-12","    Cagayan","Taguig City",1630,"Western Bicutan",0604,"pnr site fti compd","RINO","ANAMAE ","ANA MAE ",123456789,"","","","","","","","","","","7503133468fb9c52c18b9.jpg","../assets/dist/img/7503133468fb9c52c18b9.jpg"),
(183,16604213151261,"Jeremiah","Modesto","Ortiz",19,"","","Female","Single","Born Again Christian ","Filipino",09647384923,"jeremiah.ortiz@gmail.com","site","2005-12-06","    Taguig City","","","",1111,"pnr","Benito Ortiz","Grace Ortiz","Grace Ortiz",09054880971,"","","","","","","","","","","183960623368fb9d817b55f.jpg","../assets/dist/img/183960623368fb9d817b55f.jpg"),
(184,57213679264341,"Eunice","Ortega","Cuanico",23,"","","Female","Single","Catholic","FILIPINO",09829991928,"pretty_lady@gmail.com","BUTING PASIG","2002-08-19","Pasig City","","","","999 ","BALIKO","papa","mama","none",09090988434,"","","","","","","","","","","","");


DROP TABLE IF EXISTS `residence_status`;

CREATE TABLE `residence_status` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `residence_id` varchar(255) NOT NULL,
  `status` varchar(69) NOT NULL DEFAULT 'none',
  `is_approved` varchar(255) NOT NULL,
  `voters` varchar(69) NOT NULL DEFAULT 'none',
  `pwd` varchar(69) NOT NULL DEFAULT 'none',
  `pwd_info` varchar(255) NOT NULL DEFAULT 'none',
  `senior` varchar(69) NOT NULL DEFAULT 'none',
  `single_parent` varchar(69) NOT NULL DEFAULT 'none',
  `wra` varchar(255) NOT NULL,
  `4ps` varchar(255) NOT NULL,
  `purok_id` varchar(255) NOT NULL,
  `precint_id` varchar(255) NOT NULL,
  `archive` varchar(69) NOT NULL DEFAULT 'none',
  `date_added` varchar(69) NOT NULL DEFAULT 'none',
  `date_archive` varchar(69) NOT NULL DEFAULT 'none',
  `date_unarchive` varchar(69) NOT NULL DEFAULT 'none',
  UNIQUE KEY `a_i` (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=185 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `residence_status` VALUES (182,16310306578873,"INACTIVE","","YES","NO","","NO","NO","","","","","NO","09/20/2025 01:51 AM","none","none"),
(183,16604213151261,"ACTIVE","","YES","NO","","NO","NO","","","","","NO","10/03/2025 10:45 PM","none","none"),
(184,57213679264341,"ACTIVE","","YES","NO","","NO","YES","","","","","NO","10/30/2025 01:25 PM","none","none");


DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `id` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL DEFAULT 'none',
  `middle_name` varchar(255) NOT NULL DEFAULT 'none',
  `last_name` varchar(255) NOT NULL DEFAULT 'none',
  `username` varchar(255) NOT NULL DEFAULT 'none',
  `password` varchar(255) NOT NULL DEFAULT 'none',
  `user_type` varchar(255) NOT NULL DEFAULT 'none',
  `contact_number` varchar(255) NOT NULL DEFAULT 'none',
  `image` varchar(255) NOT NULL DEFAULT 'none',
  `image_path` varchar(255) NOT NULL DEFAULT 'none',
  UNIQUE KEY `a_i` (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=208 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `users` VALUES (52,1506135735699,"Justine","Dela Pena","Maraon","admin123","admin123","admin",09701185586,"182708071361a0f053c94fb.png","../assets/dist/img/182708071361a0f053c94fb.png"),
(195,174668789044820710152022021619941,"Secretary","Secretary","Secretary","secretary123","secretary123","secretary",99999999999,"",""),
(205,16310306578873,"Queen Dharyl","Dela Pena","Caporas","QueenCaporas","Queen1213","resident",09701185586,"7503133468fb9c52c18b9.jpg","../assets/dist/img/7503133468fb9c52c18b9.jpg"),
(206,16604213151261,"Jeremiah","Modesto","Ortiz","jeremiah.ortiz","jeremiah06","resident",09647384923,"183960623368fb9d817b55f.jpg","../assets/dist/img/183960623368fb9d817b55f.jpg"),
(207,57213679264341,"Eunice","Ortega","Cuanico","_aeiaaaa",12345678,"resident",09829991928,"","");


DROP TABLE IF EXISTS `vaccine`;

CREATE TABLE `vaccine` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `vaccine_id` varchar(255) NOT NULL,
  `residence_id` varchar(255) NOT NULL,
  `vaccine` varchar(255) NOT NULL,
  `second_vaccine` varchar(255) NOT NULL,
  `first_dose_date` varchar(255) NOT NULL,
  `second_dose_date` varchar(255) NOT NULL,
  `booster` varchar(255) NOT NULL,
  `booster_date` varchar(255) NOT NULL,
  `second_booster` varchar(255) NOT NULL,
  `second_booster_date` varchar(255) NOT NULL,
  PRIMARY KEY (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `vaccine` VALUES (35,3267818051106726,16455182440138,"first","second","2022-10-01","2022-10-02","first b","2022-10-03","second b","2022-10-04"),
(36,9517807083807772,54278971251733,"first","second","2022-10-01","2022-10-02","first b","2022-10-03","second b","2022-10-04");


DROP TABLE IF EXISTS `wra`;

CREATE TABLE `wra` (
  `a_i` int(11) NOT NULL AUTO_INCREMENT,
  `resident_id` varchar(255) NOT NULL,
  `nhts` varchar(255) NOT NULL,
  `pregnant` varchar(255) NOT NULL,
  `menopause` varchar(255) NOT NULL,
  `achieving` varchar(255) NOT NULL,
  `ofw` varchar(255) NOT NULL,
  `fp_method` varchar(255) NOT NULL,
  `desire_limit` varchar(255) NOT NULL,
  `desire_space` varchar(255) NOT NULL,
  `remarks` varchar(255) NOT NULL,
  PRIMARY KEY (`a_i`)
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `wra` VALUES (62,16455182440138,"NTHS","YES","YES","YES","YES","FP Method","YES","YES",""),
(63,54278971251733,"NTHS","YES","YES","YES","YES","FP Method","YES","YES","");


SET foreign_key_checks = 1;
