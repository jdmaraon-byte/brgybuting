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
) ENGINE=InnoDB AUTO_INCREMENT=1641 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(1466,"ADMIN: ADDED OFFICIAL - 103020252200524500 | KAGAWAD Denise  Simsuangco  | START 2025-10-30 END 2026-10-30","30-10-2025 10:00 PM","create"),
(1467,"ADMIN: Justine Maraon | LOGIN","5-11-2025 8:03 PM","login"),
(1468,"ADMIN: Justine Maraon | LOGOUT","5-11-2025 1:07 PM","logout"),
(1469,"RESIDENT: Eunice Cuanico | LOGIN","5-11-2025 8:08 PM","login"),
(1470,"RESIDENT: Eunice Cuanico | LOGOUT","5-11-2025 1:10 PM","logout"),
(1471,"ADMIN: Justine Maraon | LOGIN","5-11-2025 8:10 PM","login"),
(1472,"ADMIN: Justine Maraon | LOGIN","5-11-2025 8:20 PM","login"),
(1473,"ADMIN: Justine Maraon | LOGOUT","5-11-2025 2:37 PM","logout"),
(1474,"RESIDENT: Eunice Cuanico | LOGIN","5-11-2025 9:37 PM","login"),
(1475,"RESIDENT: Eunice Cuanico | LOGOUT","5-11-2025 2:39 PM","logout"),
(1476,"RESIDENT: Eunice Cuanico | LOGIN","5-11-2025 9:39 PM","login"),
(1477,"RESIDENT: Eunice Cuanico | LOGOUT","5-11-2025 2:44 PM","logout"),
(1478,"ADMIN: Justine Maraon | LOGIN","5-11-2025 9:44 PM","login"),
(1479,"ADMIN: Justine Maraon | LOGOUT","5-11-2025 2:55 PM","logout"),
(1480,"ADMIN: Justine Maraon | LOGIN","5-11-2025 10:02 PM","login"),
(1481,"ADMIN: Justine Maraon | LOGOUT","5-11-2025 3:04 PM","logout"),
(1482,"RESIDENT: Eunice Cuanico | LOGIN","5-11-2025 10:04 PM","login"),
(1483,"RESIDENT - 57213679264341: Eunice Cuanico | REQUEST CERTIFICATE - CERTIFICATE OF INDIGENCY","5-11-2025 10:05 PM","create"),
(1484,"RESIDENT: Eunice Cuanico | LOGOUT","5-11-2025 3:05 PM","logout"),
(1485,"RESIDENT: Eunice Cuanico | LOGIN","5-11-2025 10:09 PM","login"),
(1486,"RESIDENT: Eunice Cuanico - 57213679264341 | UPDATED RESIDENT HOUSE NUMBER - 57213679264341 |  FROM 999  TO HKCKAH","5-11-2025 3:09 PM","update"),
(1487,"RESIDENT - 57213679264341: Eunice Cuanico | REQUEST CERTIFICATE - CERTIFICATE","5-11-2025 10:10 PM","create"),
(1488,"RESIDENT: Eunice Cuanico | LOGOUT","5-11-2025 3:10 PM","logout"),
(1489,"ADMIN: Justine Maraon | LOGIN","5-11-2025 10:10 PM","login"),
(1490,"ADMIN: RESIDENT REQUEST CERTIFICATE ACCEPTED - 57213679264341 | PURPOSE CERTIFICATE | MESSAGE none | DATE ISSUED 2025-11-05 | DATE EXPIRED 2026-11-05","5-11-2025 3:11 PM","updated"),
(1491,"ADMIN: Justine Maraon | LOGOUT","5-11-2025 3:13 PM","logout"),
(1492,"RESIDENT: Eunice Cuanico | LOGIN","5-11-2025 10:13 PM","login"),
(1493,"RESIDENT: Eunice Cuanico | LOGOUT","5-11-2025 3:28 PM","logout"),
(1494,"RESIDENT: Eunice Cuanico | LOGIN","5-11-2025 10:29 PM","login"),
(1495,"RESIDENT: Eunice Cuanico | LOGOUT","5-11-2025 3:29 PM","logout"),
(1496,"ADMIN: Justine Maraon | LOGIN","5-11-2025 10:29 PM","login"),
(1497,"ADMIN: Justine Maraon | LOGOUT","5-11-2025 3:32 PM","logout"),
(1498,"RESIDENT: Queen Dharyl Caporas | LOGIN","7-11-2025 3:53 PM","login"),
(1499,"RESIDENT: Queen Dharyl Caporas | LOGOUT","7-11-2025 8:53 AM","logout"),
(1500,"ADMIN: Justine Maraon | LOGIN","7-11-2025 3:54 PM","login"),
(1501,"ADMIN: Justine Maraon | LOGOUT","7-11-2025 9:11 AM","logout"),
(1502,"RESIDENT: Queen Dharyl Caporas | LOGIN","7-11-2025 4:11 PM","login"),
(1503,"RESIDENT: Queen Dharyl Caporas | LOGOUT","7-11-2025 9:12 AM","logout"),
(1504,"ADMIN: Justine Maraon | LOGIN","7-11-2025 4:12 PM","login"),
(1505,"ADMIN: Justine Maraon | LOGOUT","7-11-2025 9:37 AM","logout"),
(1506,"ADMIN: Justine Maraon | LOGIN","7-11-2025 4:57 PM","login"),
(1507,"ADMIN: DELETED RESIDENT -  16310306578873 |  - Queen Dharyl Caporas","7-11-2025 9:59 AM","delete"),
(1508,"ADMIN: Justine Maraon | LOGIN","7-11-2025 9:23 PM","login"),
(1509,"ADMIN: Justine Maraon | LOGOUT","7-11-2025 2:24 PM","logout"),
(1510,"RESIDENT: Eunice Cuanico | LOGIN","7-11-2025 9:24 PM","login"),
(1511,"RESIDENT: Eunice Cuanico | LOGOUT","7-11-2025 2:36 PM","logout"),
(1512,"ADMIN: Justine Maraon | LOGIN","7-11-2025 9:36 PM","login"),
(1513,"ADMIN: Justine Maraon | LOGOUT","7-11-2025 2:47 PM","logout"),
(1514,"RESIDENT: Eunice Cuanico | LOGIN","7-11-2025 9:47 PM","login"),
(1515,"RESIDENT: Eunice Cuanico | LOGOUT","7-11-2025 2:53 PM","logout"),
(1516,"ADMIN: Justine Maraon | LOGIN","7-11-2025 9:53 PM","login"),
(1517,"RESIDENT: Eunice Cuanico | LOGIN","12-11-2025 12:58 AM","login"),
(1518,"RESIDENT: Eunice Cuanico | LOGOUT","11-11-2025 6:10 PM","logout"),
(1519,"ADMIN: Justine Maraon | LOGIN","12-11-2025 1:10 AM","login"),
(1520,"ADMIN: Justine Maraon | LOGOUT","11-11-2025 6:11 PM","logout"),
(1521,"ADMIN: Justine Maraon | LOGIN","12-11-2025 1:16 AM","login"),
(1522,"ADMIN: Justine Maraon | LOGOUT","11-11-2025 6:16 PM","logout"),
(1523,"ADMIN: Justine Maraon | LOGIN","12-11-2025 1:16 AM","login"),
(1524,"ADMIN: Justine Maraon | LOGOUT","11-11-2025 6:17 PM","logout"),
(1525,"OFFICIAL: Secretary Secretary | LOGIN","12-11-2025 1:17 AM","login"),
(1526,"OFFICIAL: Secretary Secretary | LOGOUT","11-11-2025 6:42 PM","logout"),
(1527,"ADMIN: Justine Maraon | LOGIN","12-11-2025 1:42 AM","login"),
(1528,"ADMIN: Justine Maraon | LOGOUT","11-11-2025 6:43 PM","logout"),
(1529,"OFFICIAL: Secretary Secretary | LOGIN","12-11-2025 1:43 AM","login"),
(1530,"OFFICIAL: Secretary Secretary | LOGIN","12-11-2025 7:08 PM","login"),
(1531,"OFFICIAL: Secretary Secretary | LOGOUT","12-11-2025 12:43 PM","logout"),
(1532,"ADMIN: Justine Maraon | LOGIN","12-11-2025 7:43 PM","login"),
(1533,"ADMIN: Justine Maraon | LOGOUT","12-11-2025 12:45 PM","logout"),
(1534,"OFFICIAL: Secretary Secretary | LOGIN","12-11-2025 7:45 PM","login"),
(1535,"OFFICIAL: Secretary Secretary | LOGIN","14-11-2025 9:14 PM","login"),
(1536,"OFFICAL: Secretary Secretary - 174668789044820710152022021619941 | UPDATED OFFICIAL  STATUS - 1007202521494164221 |  FROM ACTIVE TO INACTIVE","14-11-2025 2:14 PM","update"),
(1537,"OFFICAL: Secretary Secretary - 174668789044820710152022021619941 | UPDATED OFFICIAL  STATUS - 103020252200524500 |  FROM ACTIVE TO INACTIVE","14-11-2025 2:15 PM","update"),
(1538,"OFFICAL: Secretary Secretary - 174668789044820710152022021619941 | UPDATED OFFICIAL  STATUS - 1009202522051687120 |  FROM ACTIVE TO INACTIVE","14-11-2025 2:15 PM","update"),
(1539,"OFFICAL: Secretary Secretary - 174668789044820710152022021619941 | UPDATED OFFICIAL  STATUS - 103020252200524500 |  FROM INACTIVE TO ACTIVE","14-11-2025 2:15 PM","update"),
(1540,"OFFICAL: Secretary Secretary - 174668789044820710152022021619941 | UPDATED OFFICIAL  STATUS - 1009202522051687120 |  FROM INACTIVE TO ACTIVE","14-11-2025 2:15 PM","update"),
(1541,"OFFICIAL: Secretary Secretary | LOGOUT","14-11-2025 2:19 PM","logout"),
(1542,"ADMIN: Justine Maraon | LOGIN","14-11-2025 9:19 PM","login"),
(1543,"ADMIN: Justine Maraon | LOGOUT","14-11-2025 2:21 PM","logout"),
(1544,"OFFICIAL: Secretary Secretary | LOGIN","14-11-2025 9:21 PM","login"),
(1545,"OFFICIAL: Secretary Secretary | LOGIN","15-11-2025 8:18 PM","login"),
(1546,"OFFICIAL: Secretary Secretary | LOGIN","18-11-2025 2:22 PM","login"),
(1547,"OFFICIAL: Secretary Secretary | LOGIN","19-11-2025 10:32 PM","login"),
(1548,"OFFICIAL: Secretary Secretary | LOGIN","20-11-2025 2:01 PM","login"),
(1549,"OFFICIAL: Secretary Secretary | LOGOUT","20-11-2025 7:41 AM","logout"),
(1550,"ADMIN: Justine Maraon | LOGIN","20-11-2025 2:41 PM","login"),
(1551,"ADMIN: Justine Maraon | LOGOUT","20-11-2025 7:45 AM","logout"),
(1552,"OFFICIAL: Secretary Secretary | LOGIN","20-11-2025 2:45 PM","login"),
(1553,"OFFICIAL: Secretary Secretary | LOGOUT","20-11-2025 7:46 AM","logout"),
(1554,"OFFICIAL: Secretary Secretary | LOGIN","20-11-2025 2:46 PM","login"),
(1555,"OFFICIAL: Secretary Secretary | LOGOUT","20-11-2025 7:47 AM","logout"),
(1556,"ADMIN: Justine Maraon | LOGIN","20-11-2025 2:47 PM","login"),
(1557,"ADMIN: Justine Maraon | LOGOUT","20-11-2025 10:45 AM","logout"),
(1558,"RESIDENT: Eunice Cuanico | LOGIN","20-11-2025 5:45 PM","login"),
(1559,"RESIDENT: Eunice Cuanico | LOGOUT","20-11-2025 10:47 AM","logout"),
(1560,"RESIDENT: Eunice Cuanico | LOGIN","20-11-2025 5:47 PM","login"),
(1561,"RESIDENT: Eunice Cuanico | LOGIN","21-11-2025 7:12 PM","login"),
(1562,"RESIDENT: Eunice Cuanico | LOGOUT","21-11-2025 12:53 PM","logout"),
(1563,"ADMIN: Justine Maraon | LOGIN","21-11-2025 7:53 PM","login"),
(1564,"RESIDENT: Eunice Cuanico | LOGIN","21-11-2025 9:10 PM","login"),
(1565,"RESIDENT: Eunice Cuanico | LOGIN","24-11-2025 9:41 PM","login"),
(1566,"RESIDENT: Eunice Cuanico | LOGOUT","24-11-2025 3:04 PM","logout"),
(1567,"ADMIN: Justine Maraon | LOGIN","24-11-2025 10:04 PM","login"),
(1568,"ADMIN: Justine Maraon | LOGIN","24-11-2025 10:31 PM","login"),
(1569,"ADMIN: Justine Maraon | LOGOUT","24-11-2025 3:40 PM","logout"),
(1570,"RESIDENT: Eunice Cuanico | LOGIN","24-11-2025 10:40 PM","login"),
(1571,"ADMIN: Justine Maraon | LOGIN","24-11-2025 11:25 PM","login"),
(1572,"ADMIN: Justine Maraon | LOGIN","25-11-2025 7:57 PM","login"),
(1573,"ADMIN: Justine Maraon | LOGOUT","26-11-2025 8:15 AM","logout"),
(1574,"RESIDENT: Eunice Cuanico | LOGIN","26-11-2025 3:16 PM","login"),
(1575,"RESIDENT: Eunice Cuanico | LOGOUT","26-11-2025 8:16 AM","logout"),
(1576,"ADMIN: Justine Maraon | LOGIN","26-11-2025 3:16 PM","login"),
(1577,"ADMIN: Justine Maraon | LOGIN","26-11-2025 6:31 PM","login"),
(1578,"RESIDENT: Eunice Cuanico | LOGIN","26-11-2025 11:19 PM","login"),
(1579,"RESIDENT: Eunice Cuanico | LOGOUT","26-11-2025 4:21 PM","logout"),
(1580,"ADMIN: Justine Maraon | LOGIN","26-11-2025 11:21 PM","login"),
(1581,"ADMIN: Justine Maraon | LOGOUT","26-11-2025 6:09 PM","logout"),
(1582,"RESIDENT: Eunice Cuanico | LOGIN","27-11-2025 1:10 AM","login"),
(1583,"ADMIN: Justine Maraon | LOGIN","27-11-2025 12:35 PM","login"),
(1584,"ADMIN: Justine Maraon | LOGOUT","27-11-2025 6:46 AM","logout"),
(1585,"RESIDENT: Eunice Cuanico | LOGIN","27-11-2025 1:46 PM","login"),
(1586,"RESIDENT: Eunice Cuanico | LOGIN","27-11-2025 11:44 PM","login"),
(1587,"RESIDENT: Eunice Cuanico | LOGOUT","27-11-2025 4:59 PM","logout"),
(1588,"ADMIN: Justine Maraon | LOGIN","27-11-2025 11:59 PM","login"),
(1589,"ADMIN: Justine Maraon | LOGOUT","27-11-2025 5:02 PM","logout"),
(1590,"RESIDENT: Eunice Cuanico | LOGIN","28-11-2025 12:02 AM","login"),
(1591,"RESIDENT: Eunice Cuanico | LOGOUT","27-11-2025 5:22 PM","logout"),
(1592,"ADMIN: Justine Maraon | LOGIN","28-11-2025 12:23 AM","login"),
(1593,"ADMIN: Justine Maraon | LOGOUT","27-11-2025 5:29 PM","logout"),
(1594,"RESIDENT: Eunice Cuanico | LOGIN","28-11-2025 12:29 AM","login"),
(1595,"RESIDENT: Eunice Cuanico | LOGOUT","27-11-2025 5:37 PM","logout"),
(1596,"ADMIN: Justine Maraon | LOGIN","28-11-2025 12:37 AM","login"),
(1597,"ADMIN: UPDATED OFFICIAL STATUS  -  1007202521494164221 |  FROM INACTIVE TO ACTIVE","27-11-2025 5:47 PM","update"),
(1598,"ADMIN: UPDATED OFFICIAL STATUS  -  103020252200524500 |  FROM ACTIVE TO INACTIVE","27-11-2025 5:47 PM","update"),
(1599,"ADMIN: UPDATED OFFICIAL STATUS  -  1009202522051687120 |  FROM ACTIVE TO INACTIVE","27-11-2025 5:47 PM","update"),
(1600,"ADMIN: Justine Maraon | LOGOUT","27-11-2025 6:16 PM","logout"),
(1601,"RESIDENT: Eunice Cuanico | LOGIN","28-11-2025 1:17 AM","login"),
(1602,"RESIDENT: Eunice Cuanico | LOGOUT","27-11-2025 6:28 PM","logout"),
(1603,"ADMIN: Justine Maraon | LOGIN","28-11-2025 1:28 AM","login"),
(1604,"ADMIN: Justine Maraon | LOGIN","28-11-2025 2:32 PM","login"),
(1605,"ADMIN: Justine Maraon | LOGOUT","28-11-2025 7:54 AM","logout"),
(1606,"RESIDENT: Eunice Cuanico | LOGIN","28-11-2025 2:54 PM","login"),
(1607,"RESIDENT: Eunice Cuanico | LOGOUT","28-11-2025 8:13 AM","logout"),
(1608,"RESIDENT: Eunice Cuanico | LOGIN","28-11-2025 3:19 PM","login"),
(1609,"RESIDENT: Eunice Cuanico | LOGOUT","28-11-2025 8:21 AM","logout"),
(1610,"RESIDENT: Eunice Cuanico | LOGIN","9-12-2025 10:05 PM","login"),
(1611,"RESIDENT: Eunice Cuanico | LOGOUT","9-12-2025 3:09 PM","logout"),
(1612,"ADMIN: Justine Maraon | LOGIN","9-12-2025 10:09 PM","login"),
(1613,"ADMIN: Justine Maraon | LOGIN","10-12-2025 11:15 PM","login"),
(1614,"ADMIN: Justine Maraon | LOGOUT","10-12-2025 4:16 PM","logout"),
(1615,"ADMIN: Justine Maraon | LOGIN","10-12-2025 11:16 PM","login"),
(1616,"ADMIN: Justine Maraon | LOGIN","13-12-2025 10:04 PM","login"),
(1617,"ADMIN: Justine Maraon | LOGOUT","13-12-2025 3:17 PM","logout"),
(1618,"RESIDENT: Eunice Cuanico | LOGIN","13-12-2025 10:18 PM","login"),
(1619,"RESIDENT: Eunice Cuanico | LOGOUT","13-12-2025 3:18 PM","logout"),
(1620,"ADMIN: Justine Maraon | LOGIN","13-12-2025 10:18 PM","login"),
(1621,"ADMIN: Justine Maraon | LOGOUT","13-12-2025 4:31 PM","logout"),
(1622,"RESIDENT: Eunice Cuanico | LOGIN","13-12-2025 11:31 PM","login"),
(1623,"RESIDENT: Eunice Cuanico | LOGOUT","13-12-2025 4:34 PM","logout"),
(1624,"OFFICIAL: Secretary Secretary | LOGIN","13-12-2025 11:34 PM","login"),
(1625,"OFFICIAL: Secretary Secretary | LOGOUT","13-12-2025 4:36 PM","logout"),
(1626,"ADMIN: Justine Maraon | LOGIN","13-12-2025 11:36 PM","login"),
(1627,"ADMIN: Justine Maraon | LOGIN","14-12-2025 2:25 PM","login"),
(1628,"ADMIN: Justine Maraon | LOGIN","14-12-2025 4:00 PM","login"),
(1629,"ADMIN: UPDATED RESIDENT MUNICPALITY -  57213679264341 |  FROM  TO Pasig City","14-12-2025 9:28 AM","update"),
(1630,"ADMIN: Justine Maraon | LOGIN","15-12-2025 8:02 AM","login"),
(1631,"ADMIN: ADDED OFFICIAL - 121520250807218560 | SK KAGAWAD First  Last   | START 2025-12-01 END 2025-12-15","15-12-2025 8:07 AM","create"),
(1632,"ADMIN: ADDED OFFICIAL - 121520250813229320 | SK KAGAWAD John Doe  | START 2025-08-14 END 2025-12-04","15-12-2025 8:13 AM","create"),
(1633,"ADMIN: DELETED RESIDENT -  57213679264341 |  - Eunice Cuanico","15-12-2025 1:14 AM","delete"),
(1634,"ADMIN: DELETED RESIDENT -  16604213151261 |  - Jeremiah Ortiz","15-12-2025 1:14 AM","delete"),
(1635,"ADMIN: UNDELETED RESIDENT -  57213679264341 |  - Eunice Cuanico","16-12-2025 4:56 PM","delete"),
(1636,"ADMIN: UNDELETED RESIDENT -  16604213151261 |  - Jeremiah Ortiz","16-12-2025 4:56 PM","delete"),
(1637,"ADMIN: UNDELETED RESIDENT -  16310306578873 |  - Queen Dharyl Caporas","16-12-2025 4:56 PM","delete"),
(1638,"ADMIN: DELETED RESIDENT -  57213679264341 |  - Eunice Cuanico","16-12-2025 4:56 PM","delete"),
(1639,"ADMIN: UPDATED OFFICIAL STATUS  -  103020252200524500 |  FROM INACTIVE TO ACTIVE","18-12-2025 6:55 AM","update"),
(1640,"ADMIN: UPDATED OFFICIAL STATUS  -  1009202522051687120 |  FROM INACTIVE TO ACTIVE","18-12-2025 6:55 AM","update");


DROP TABLE IF EXISTS `announcements`;

CREATE TABLE `announcements` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `created_by` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `announcements` VALUES (22,"??MAGANDANG UMAGA BARANGAY BUTING!","TANONG: Bakit pinapayuhan ang lahat na mag UPDATE ng kanilang PasigPass?\r\nSAGOT: Maraming kapakipakinabang na transakyon ang maaaring pag gamitan ng inyong PasigPass lalo na at may kinalaman sa mga transaksyon sa Pasig City Hall at kailangan po ito sa pag claim ng Pamaskong Handog mula po sa Pasig City LGU.\r\nKaya hinihikayat po ang lahat na mag update ng kanilang PasigPass.\r\nNaririto po ang link https://pasigpass.pasigcity.gov.ph/\r\nPara sa mga taga Buting na nalilito, nahihirapan, walang internet sa bahay at sa mga nais pong magpatulong mag UPDATE, magpunta lamang po sa\r\nButing Barangay Hall \r\nLunes hanggang Biyernes\r\n9:00 AM hanggang 3:00 PM\r\nMagdala ng valid Government Issued ID at cellphone.\r\nTutulungan po namin kayo sa abot ng aming makakaya.\r\nMaraming Salamat po! ???","1764259311_buting.jpg","","2025-11-28 00:01:20"),
(23,"#??????????? ????????","Awtomatikong suspendido ang in-person classes simula Kindergarten hangggang Senior High School (K-12), kabilang ang mga nasa Day Care (Early Childhood Development Center) at Alternative Learning Systems, sa mga pribado at pampublikong paaralan sa Lungsod ng Pasig ngayong araw, 25 November 2025.\r\nKaugnay ito ng nakataas na YELLOW HEAVY RAINFALL WARNING ayon sa 02:00AM issuance mula sa PAGASA. Ang awtomatikong suspensyon ay alinsunod sa Executive Order No. PCG-25, s. 2025.\r\nInaasahang magpapatupad ang mga paaralan ng alternative delivery mode of learning alinsunod sa Learning and Service Continuity Plans ng mga ito.\r\n__ \r\nHeavy Rainfall Warning No. 4 #NCR_PRSD (PPAGASA-National Capital Region PRSD | https://www.facebook.com/share/p/17SNRLDWtQ/","1764260707_walangpasok.jpg","","2025-11-28 00:24:43"),
(24,"????????? ?????? ????","Distribution Schedule\r\nNovember 22, 2025 | Saturday\r\n• Buting\r\nMga residente ng Buting, mag-ingay dahil sa inyong barangay ang ????? ??? ng Pamaskong Handog 2025 kaya ihanda na ang verified PasigPass QR code!\r\n___\r\n???????????? ???????\r\n????? ???????? ??????: Katulad ng dating gawi, araw-araw po ang posting ng schedule ng Pamaskong Handog distribution. \r\nIpo-post ito tuwing umaga sa mismong araw ng scheduled distribution. [Ito ay para maiwasan ang pagdayo ng mga taga ibang lugar para makakuha ng Pamaskong Handog packs.]\r\nKaya naman i-check ang Facebook Page ng Pasig City Public Information Office tuwing 05:00AM para hindi mahuli sa balita!\r\n?????-??-????? ????????????: Hintayin sa bahay ang distribution team dahil bahay-bahay pa rin po ang mode of distribution ng Pamaskong Handog.\r\n????? ????????? ?????? ???? ???????: Tandaan: Isang pamilya =  isang VERIFIED PasigPass QR Code = sang Pamaskong Handog. \r\nKaya naman kung may tatlong pamilya sa isang bahay, tatlong verified PasigPass QR code ang kailangang ipa-scan, at tatlong Pamaskong handog packs ang matatanggap.\r\nTandaan! Hindi po ang bilang ng verified PasigPass QR code kada pamilya ang batayan ng bigayan ng Pamaskong Handog. Kung ang isang pamilya ay may limang miyembro - at lahat sila ay verified na ang PasigPass....maraming salamat po sa pagsuporta sa programang ito ng Pamahalaang Lungsod tungo sa isang data-driven governance! \r\nIsang verified PasigPass QR code lamang po ang kailangan kada pamilya para makakuha ng isang Pamaskong Handog pack.\r\n?? ???? ??? ?????? ??:  Kapag walang naabutang tao sa bahay, we gotchu! Dahil mag-iiwan ang Pamaskong Handog Distribution Team ng Form na may instruction kung paano maike-claim ang Pamaskong Handog.\r\n???? ?? ????? ?????????: May ibang schedule ng distribution ang mga condominium. Kasalukuyang nakikipag-ugnayan na ang Pamaskong Handog Team sa condominium administrators para rito.\r\nNgayon pa lang, babati na kami! \r\n\r\nIsang Maligayang Pasko at Manigong Bagong Taon, mga Pasigueño!","1764260804_Pamaskong Handog.jpg","","2025-11-28 00:26:13"),
(25,"LIBRENG MEDICAL AND DENTAL MISSION PARA SA BUTINGUEÑO! ?","Inaanyayahan ang lahat na magpunta at magpatingin  sa Free Medical & Dental Mission na may libreng Diabetes Screening (FBS) at libreng prescription eyeglass ???\r\n? Barangay Buting Covered Court\r\n?️ Nobyembre 16, 2025 (Linggo)\r\n⏰ 8:00 AM – 12:00 NN\r\nIto ay hatid sa atin ng PASIG HOST LIONS CLUB , Eurotel, Sogo Cares, The Fort Denteam at ng Buting Barangay Council sa pangunguna ng ating butihing Punong Barangay Kap. Jhigs Servillon  ?\r\nMagpunta at magpa Check-up na dahil sa Barangay Buting, kalusugan ng bawat Butingueño ang ating prioridad! ???‍?‍?‍? ??\r\n#SerbisyongTapat\r\n#KalusuganNgButingueño\r\n#BrgyButingCares\r\n#KapJigsServillon\r\n#butingbarangaycouncil\r\n#PasigHostLionsClub\r\n#Eurotel\r\n#SogoCares\r\n#TheFortDenteam\r\n#FreeMedicalAndDentalMission","1764260959_581932266_122223057332116698_2113193226135432652_n.jpg","","2025-11-28 00:29:03");


DROP TABLE IF EXISTS `backup`;

CREATE TABLE `backup` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `path` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=179 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `backup` VALUES (177,"BackupFile-12162025_165710.sql"),
(178,"BackupFile-12182025_070901.sql");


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
) ENGINE=InnoDB AUTO_INCREMENT=74 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `certificate_request` VALUES (64,"3906420271006202519232843652703390368e3a6b06a94d",16604213151261,"none","BLOTTER","none","2025-10-09","10/06/2025","2026-10-09","ACCEPTED"),
(65,"11941191810062025192400075148471694768e3a6d0125a2",16604213151261,"none","CERTIFICATE","none","","10/06/2025","","PENDING"),
(66,"187422222210072025203917700100737564368e509f5aaef9",16604213151261,"none","Certificate","none","","10/07/2025","","PENDING"),
(67,"1794381241007202521043077252101460168e50fdebca99",16604213151261,"none","Blotter","none","","10/07/2025","","PENDING"),
(68,"49405191410072025210929498211488101768e5110979cd8",16604213151261,"none","CERTIFICATE OF INDIGENCY","none","2025-01-12","10/07/2025","2026-02-12","ACCEPTED"),
(69,"123382140810162025232948819210729455468f10f6cc8134",16310306578873,"none","BLOTTER","none","","10/16/2025","","PENDING"),
(70,"20704640781030202513264259215331731916902f71290ac8",57213679264341,"none","CERTIFICATE OF INDIGENCY","none","2025-10-25","10/30/2025","2025-10-30","ACCEPTED"),
(71,"1695113407103020251346278807795908796902fbb3d70de",57213679264341,"none","CERTIFICATE OF INDIGENCY","none","2025-10-30","10/30/2025","2026-12-30","ACCEPTED"),
(72,"158698693011052025220528914332389213690b59a8df4a5",57213679264341,"none","certificate of indigency","none","","11/05/2025","","PENDING"),
(73,"10704365811052025221009407133452935690b5ac16393b",57213679264341,"none","CERTIFICATE","none","2025-11-05","11/05/2025","2026-11-05","ACCEPTED");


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
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `official_information` VALUES (65,1007202521494164221,"Justine","Dela Pena","Maraon","","2004-01-12","Taguig City","Female",21,"Single","BAC","Filipino","Taguig",947297,"Western Bicutan",8834,"pnr","903r","jmaraon500@gmail.com",9317624966,"","","","","143524186569288c0004c9d.jpg","../assets/dist/img/143524186569288c0004c9d.jpg"),
(66,1009202522051687120,"Jilian Nicole","","Lechuga","","2005-09-04","pasig","Female",20,"Single","Catholic","Filipino","Paaig",1630,"San Juaquin",1111,"pnr","site","jiliannicole.12@gmail.com",9647384923,"","","","","",""),
(67,103020252200524500,"Denise ","","Simsuangco","","2025-10-30","Pateros","",0,"Single","Catholic","Filipino","Pasig",1609,"Buting",604,123,"Buting","denise.simsuangco@gmail.com",9701185586,"Renaldo","Dorina","Dorina",905477480,"",""),
(68,121520250807218560,"First ","Middle ","Last ","","2025-12-15","Place","",0,"Single","Religion","Filipino","Pasig",125,"Buting",125986,"Street",4441455,"firstlast@gmail.com",1541216223,"Father","Mother","Mother",12133244,"",""),
(69,121520250813229320,"John","M","Doe","","2025-12-10","Place","",0,"Married","Religion","Filipino","Municipality",14585,"Barangay",15459535645,"Street",144548721332,"johndoe@gmail.com",24353232555,"","","","","","");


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
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `official_status` VALUES (59,1007202521494164221,619131249471207208162022141229307,"","NO","2025-09-12","2025-09-12","NO","","ACTIVE","YES","YES","10/07/2025 09:49 PM","none"),
(60,1009202522051687120,268778674891281501142022025704271,"","NO","2004-09-12","2026-09-12","NO","","ACTIVE","YES","NO","10/09/2025 10:05 PM","none"),
(61,103020252200524500,268778674891281501142022025704271,"","NO","2025-10-30","2026-10-30","NO","","ACTIVE","YES","NO","10/30/2025 10:00 PM","none"),
(62,121520250807218560,811981911875128801142022163118246,"","NO","2025-12-01","2025-12-15","NO","","ACTIVE","YES","NO","12/15/2025 08:07 AM","none"),
(63,121520250813229320,811981911875128801142022163118246,"","NO","2025-08-14","2025-12-04","NO","","ACTIVE","YES","NO","12/15/2025 08:13 AM","none");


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

INSERT INTO `residence_information` VALUES (182,16310306578873,"Queen Dharyl","Dela Pena","Caporas",18,"","","Female","Single","BAC","Filipino",9701185586,"jeydierosas@gmail.com","fti compd","2007-09-12","    Cagayan","Taguig City",1630,"Western Bicutan",604,"pnr site fti compd","RINO","ANAMAE ","ANA MAE ",123456789,"","","","","","","","","","","7503133468fb9c52c18b9.jpg","../assets/dist/img/7503133468fb9c52c18b9.jpg"),
(183,16604213151261,"Jeremiah","Modesto","Ortiz",19,"","","Female","Single","Born Again Christian ","Filipino",9647384923,"jeremiah.ortiz@gmail.com","site","2005-12-06","    Taguig City","","","",1111,"pnr","Benito Ortiz","Grace Ortiz","Grace Ortiz",9054880971,"","","","","","","","","","","183960623368fb9d817b55f.jpg","../assets/dist/img/183960623368fb9d817b55f.jpg"),
(184,57213679264341,"Eunice","Ortega","Cuanico",23,"","","Female","Single","Catholic","FILIPINO",9829991928,"pretty_lady@gmail.com","BUTING PASIG","2002-08-19","  Pasig City","","","","HKCKAH","BALIKO","papa","mama","none",9090988434,"","","","","","","","","","","","");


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

INSERT INTO `residence_status` VALUES (182,16310306578873,"ACTIVE","","YES","NO","","NO","NO","","","","","NO","09/20/2025 01:51 AM","11/07/2025 09:59 AM","12/16/2025 04:56 PM"),
(183,16604213151261,"ACTIVE","","YES","NO","","NO","NO","","","","","NO","10/03/2025 10:45 PM","12/15/2025 01:14 AM","12/16/2025 04:56 PM"),
(184,57213679264341,"INACTIVE","","YES","NO","","NO","YES","","","","","YES","10/30/2025 01:25 PM","12/16/2025 04:56 PM","12/16/2025 04:56 PM");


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

INSERT INTO `users` VALUES (52,1506135735699,"Justine","Dela Pena","Maraon","admin123","admin123","admin",9701185586,"182708071361a0f053c94fb.png","../assets/dist/img/182708071361a0f053c94fb.png"),
(195,174668789044820710152022021619941,"Secretary","Secretary","Secretary","secretary123","secretary123","secretary",99999999999,"686319404691871510cc17.jpg","../assets/dist/img/686319404691871510cc17.jpg"),
(205,16310306578873,"Queen Dharyl","Dela Pena","Caporas","QueenCaporas","Yayang123","resident",9701185586,"7503133468fb9c52c18b9.jpg","../assets/dist/img/7503133468fb9c52c18b9.jpg"),
(206,16604213151261,"Jeremiah","Modesto","Ortiz","jeremiah.ortiz","jeremiah06","resident",9647384923,"183960623368fb9d817b55f.jpg","../assets/dist/img/183960623368fb9d817b55f.jpg"),
(207,57213679264341,"Eunice","Ortega","Cuanico","_aeiaaaa",12345678,"resident",9829991928,"","");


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
