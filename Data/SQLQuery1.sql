-- phpMyAdmin SQL Dump
-- version 3.4.9
-- http://www.phpmyadmin.net
--
-- Host: localhost
-- Generation Time: Apr 09, 2024 at 03:04 PM
-- Server version: 5.5.20
-- PHP Version: 5.3.10

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `shoplaptop`
--
CREATE DATABASE `amthuc` DEFAULT CHARACTER SET utf8 COLLATE utf8_unicode_ci;
USE `amthuc`;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_nguoidung`
--

DROP TABLE IF EXISTS `tbl_nguoidung`;
CREATE TABLE IF NOT EXISTS `tbl_nguoidung` (
  `MaNguoiDung` int(10) NOT NULL AUTO_INCREMENT,
  `TenNguoiDung` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `TenDangNhap` varchar(50) COLLATE utf8_unicode_ci NOT NULL,
  `MatKhau` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  `QuyenHan` tinyint(1) NOT NULL,
  `Khoa` tinyint(1) NOT NULL,
  PRIMARY KEY (`MaNguoiDung`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=5;

--
-- Dumping data for table `tbl_nguoidung`
--

INSERT INTO `tbl_nguoidung` (`MaNguoiDung`,`TenNguoiDung`, `TenDangNhap`, `MatKhau`, `QuyenHan`, `Khoa`) VALUES
(1, 'Trần Văn A', 'tva', '202cb962ac59075b964b07152d234b70', 1, 0), 
(2,'Nguyễn Văn Hùng', 'nvhung', '202cb962ac59075b964b07152d234b70', 1, 0),
(3,'Nguễn Thị D', 'ntd', '202cb962ac59075b964b07152d234b70', 2, 0),
(4,'Trần Văn C', 'tvc123456', '202cb962ac59075b964b07152d234b70', 2, 0);


-- --------------------------------------------------------

--
-- Table structure for table `tbl_nhasanxuat`
--

DROP TABLE IF EXISTS `tbl_loaimon`;
CREATE TABLE IF NOT EXISTS `tbl_loaimon` (
  `IdLoaiMon` int(20) NOT NULL AUTO_INCREMENT,
  `TenLoaiMon` varchar(100) COLLATE utf8_unicode_ci NOT NULL,
  PRIMARY KEY (`IdLoaiMon`)
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=4 ;

--
-- Dumping data for table `tbl_nhasanxuat`
--

INSERT INTO `tbl_loaimon` (`IdLoaiMon`, `TenLoaiMon`) VALUES
(1, 'Hàn Quốc'),
(2, 'Trung Quốc'),
(3, 'Nhật Bản');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sanpham`
--

DROP TABLE IF EXISTS `tbl_monan`;
CREATE TABLE IF NOT EXISTS `tbl_monan` (
  `IdMonAn` int(10) NOT NULL AUTO_INCREMENT,
  `MaMonAn` varchar(20) COLLATE utf8_unicode_ci NOT NULL,
  `TenMonAn` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `IdLoaiMon` int(20) NOT NULL,
  `HinhAnh` varchar(200) COLLATE utf8_unicode_ci NOT NULL,
  `DonGia` int(10) NOT NULL,
  `MoTa` varchar(2500) COLLATE utf8_unicode_ci NOT NULL,
  `NguyenLieuChinh` varchar(250) COLLATE utf8_unicode_ci NOT NULL,
  `SoLuong` int(10) NOT NULL,
  `TiLeGiamGia` int(4) NOT NULL,
  `LuotXem` int(11) NOT NULL,
  PRIMARY KEY (`IdMonAn`),
  FOREIGN KEY (`IdLoaiMon`) REFERENCES `tbl_loaimon`(`IdLoaiMon`) 
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB  DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci AUTO_INCREMENT=41 ;

--
-- Dumping data for table `tbl_sanpham`
--

INSERT INTO `tbl_monan` (`IdMonAn`, `MaMonAn`, `TenMonAn`, `IdLoaiMon`, `HinhAnh`, `DonGia`, `MoTa`,`NguyenLieuChinh`, `SoLuong`, `TiLeGiamGia`, `LuotXem`) VALUES
(1, 'HQ01','Kimchi (김치)',1,'images/hq_1.jpg',60000,'Kimchi là món rau củ lên men đặc trưng, thường làm từ cải thảo hoặc củ cải kết hợp cùng ớt bột Hàn Quốc, tỏi và gừng.
Vị chua cay mạnh mẽ và hương thơm đặc biệt khiến nó trở thành linh hồn của ẩm thực Hàn.
Kimchi không chỉ là món phụ mà còn được dùng trong nhiều món chính như canh, cơm chiên, mì, v.v.','Cải thảo, ớt bột Hàn, tỏi',30,3,30),

(2, 'HQ02','Bibimbap (비빔밥)',1,'images/hq_2.jpg',90000,'Bibimbap là cơm trộn nổi tiếng với sự kết hợp hài hòa giữa cơm nóng, rau trộn, thịt bò, trứng và tương ớt Gochujang.
Mỗi thành phần được bày biện riêng biệt, tạo nên một bức tranh màu sắc bắt mắt.
Khi trộn đều, món ăn mang đến sự hòa quyện tuyệt vời giữa vị cay, mặn, béo và ngọt.','Cơm trắng, rau, trứng, thịt bò, gochujang.',20,2,25),

(3, 'HQ03','Tteokbokki (떡볶이)',1,'images/hq_3.jpg',50000,'Tteokbokki là món ăn đường phố nổi tiếng gồm bánh gạo dẻo nấu với nước sốt cay ngọt làm từ tương ớt Hàn.
Thường được ăn kèm chả cá, trứng luộc, và hành lá.
Món ăn có vị cay ấm, thơm ngon, rất được giới trẻ yêu thích.','Bánh gạo, gochujang, chả cá.',32,3,32),

(4, 'HQ04','Samgyeopsal (삼겹살)',1,'images/hq_4.jpg',160000,'Samgyeopsal là thịt ba chỉ heo nướng không ướp, ăn kèm rau sống, kimchi và nước chấm đặc biệt.
Người ăn tự nướng tại bàn, tạo nên trải nghiệm thú vị và ấm cúng.
Lớp thịt giòn rụm bên ngoài, mềm ngọt bên trong, cực kỳ hấp dẫn.','Thịt ba chỉ, rau xà lách, tỏi.',10,3,37),

(5, 'HQ05','Japchae (잡채)',1,'images/hq_5.jpg',70000,'Japchae là món miến xào kiểu Hàn được làm từ miến khoai lang, thịt bò, cà rốt, hành tây, rau cải và nấm.
Miến có độ dai đặc trưng, hòa quyện với nước sốt ngọt mặn hài hòa.
Thường xuất hiện trong các dịp lễ, tiệc truyền thống của Hàn Quốc.','Miến khoai lang, thịt bò, rau củ.',100,3,74),

(6, 'HQ06','Sundubu-jjigae (순두부찌개)',1,'images/hq_6.jpg',80000,'Sundubu-jjigae là canh đậu phụ non nấu với nước dùng cay, thường có hải sản, thịt heo hoặc bò và trứng.
Đậu phụ mềm mịn tan trong miệng, nước dùng cay nóng kích thích vị giác.
Thích hợp thưởng thức trong những ngày lạnh.','Đậu phụ non, trứng, thịt bằm/hải sản.',47,3,37),

(7, 'HQ07','Bulgogi (불고기)',1,'images/hq_7.jpg',100000,'Bulgogi là món thịt bò thái mỏng, ướp với nước tương, tỏi, đường và lê nghiền để tạo vị ngọt tự nhiên.
Thịt được nướng hoặc xào cho mềm thơm, ăn kèm rau và cơm trắng.
Đây là một trong những món ăn dễ ăn và phổ biến nhất của Hàn Quốc.','Thịt bò, nước tương, lê, tỏi.',47,3,37),

(8, 'HQ08','Kimchi-jjigae (김치찌개)',1,'images/hq_8.jpg',70000,'Kimchi-jjigae là canh kimchi nấu cùng thịt ba chỉ, đậu phụ, hành lá và đôi khi có thêm mì hoặc miến.
Nước canh cay nồng, đậm vị lên men của kimchi, rất bắt cơm.
Là món ăn gia đình quen thuộc, thường được dùng trong các bữa cơm hằng ngày.','Kimchi, thịt ba chỉ, đậu phụ.',47,3,37),

(9, 'HQ09','Gimbap (김밥)',1,'images/hq_9.jpg',70000,'Gimbap là cơm cuộn rong biển gồm cơm trắng trộn mè, cuộn cùng rau, trứng, xúc xích, hoặc cá ngừ.
Được cắt thành khoanh tròn nhỏ, dễ mang đi, tiện lợi cho những buổi picnic hoặc ăn nhẹ.
Gimbap có vị thanh, dễ ăn, không cay.','Cơm, rong biển, trứng, xúc xích, rau.',47,3,37),

(10, 'HQ10','Naengmyeon (냉면)',1,'images/hq_10.jpg',70000,'Naengmyeon là mì lạnh với sợi mì làm từ kiều mạch hoặc khoai, ăn kèm nước dùng mát lạnh, lát thịt bò, dưa leo và trứng.
Thường ăn vào mùa hè để giải nhiệt.
Món ăn có vị chua nhẹ, thanh mát và rất độc đáo.','Mì kiều mạch, nước dùng lạnh, trứng luộc.',47,3,37),

(11, 'HQ11','Dakgalbi (닭갈비)',1,'images/hq_11.jpg',120000,'Dakgalbi là món gà xào cay cùng bắp cải, hành tây, bánh gạo và đôi khi thêm phô mai tan chảy.
Được nấu trên chảo lớn ngay tại bàn, cho phép thực khách tự trộn và ăn nóng.
Vị cay ngọt hấp dẫn và phần nước sốt sánh đặc là điểm nổi bật của món này.','Thịt gà, bắp cải, gochujang, phô mai.',47,3,37),

(12, 'HQ12','Haemul Pajeon (해물파전)',1,'images/hq_12.jpg',90000,'Haemul Pajeon là bánh kếp làm từ bột gạo và trứng, chiên với hành lá và hải sản như mực, tôm.
Vỏ bánh giòn rụm, nhân mềm thơm, ăn kèm nước chấm pha xì dầu và giấm.
Là món khai vị phổ biến trong các quán rượu Hàn.','Hành lá, mực, tôm, bột mì.',47,3,37),

(13, 'HQ13','Hotteok (호떡)',1,'images/hq_13.jpg',20000,'Hotteok là bánh rán ngọt với lớp vỏ mềm dai, bên trong nhân đường nâu, quế và đậu phộng.
Món ăn đường phố rất được yêu thích vào mùa đông.
Khi cắn vào, nhân nóng chảy tạo cảm giác ngọt ấm và thơm phức.','Bột mì, đường nâu, quế, đậu phộng.',47,4,37),

(14, 'HQ14','Jjajangmyeon (짜장면)',1,'images/hq_14.jpg',20000,'Jjajangmyeon là mì sốt tương đen làm từ đậu nành lên men, nấu cùng thịt băm và rau củ.
Sốt đậm đà, béo ngậy, phủ lên mì sợi dai mịn.
Dù có nguồn gốc Trung Hoa, nhưng đây là món ăn rất phổ biến và đặc trưng ở Hàn Quốc.','Mì tươi, tương đen chunjang, thịt heo.',47,4,37),

(15, 'NB01','Sushi (寿司)',3,'images/nb_1.jpg',110000,'Sushi là món ăn biểu tượng của Nhật Bản, gồm cơm trộn giấm kết hợp với hải sản sống hoặc chín, có thể cuộn (maki) hoặc nắm (nigiri).
Thường ăn kèm với wasabi, gừng ngâm và nước tương.
Hương vị tinh tế, thanh nhẹ và đậm chất truyền thống.','Cơm giấm, cá hồi/cá ngừ, rong biển.',47,3,37),

(16, 'NB02','Sashimi (刺身)',3,'images/nb_2.jpg',140000,'Sashimi là những lát hải sản tươi sống được cắt tỉ mỉ và trình bày đẹp mắt.
Thường ăn kèm với wasabi, nước tương và củ cải bào sợi.
Món ăn thể hiện sự tinh tế và độ tươi ngon của nguyên liệu.','Cá hồi, cá ngừ, bạch tuộc, sò điệp.',47,4,37),

(17, 'NB03','Ramen (ラーメン)',3,'images/nb_3.jpg',100000,'Ramen là món mì nước nổi tiếng với nước dùng ninh từ xương, cá hoặc miso.
Mỗi vùng có một kiểu ramen riêng, đi kèm topping như trứng lòng đào, chashu, rong biển.
Nước dùng đậm đà, sợi mì dai, hương vị phong phú.','Mì ramen, nước dùng, thịt heo, trứng.',47,3,37),

(18, 'NB04','Tempura (天ぷら)',3,'images/nb_4.jpg',90000,'Tempura là món chiên giòn kiểu Nhật gồm hải sản, rau củ được nhúng bột nhẹ và chiên nhanh.
Vỏ ngoài giòn tan, giữ nguyên độ tươi bên trong.
Thường ăn kèm nước chấm đặc trưng và củ cải bào.','Tôm, bí đỏ, cà tím, bột tempura.',47,2,37),

(19, 'NB05','Okonomiyaki (お好み焼き)',3,'images/nb_5.jpg',90000,'Okonomiyaki là món bánh xèo Nhật làm từ bắp cải, thịt, hải sản trộn bột mì rồi chiên áp chảo.
Phía trên rưới sốt okonomiyaki, mayonnaise, cá bào và rong biển.
Món ăn đậm đà, béo nhẹ và rất được yêu thích ở Osaka và Hiroshima.','Bột bánh, bắp cải, thịt/xúc xích, mực.',47,3,37),

(20, 'NB06','Takoyaki (たこ焼き)',3,'images/nb_6.jpg',40000,'Takoyaki là những viên bột tròn giòn ngoài, mềm bên trong, nhân là bạch tuộc cắt nhỏ.
Rưới thêm sốt takoyaki, mayonnaise, cá bào và rong biển.
Là món ăn vặt đường phố phổ biến, thơm ngon và vui mắt.','Bột bánh, bạch tuộc, sốt takoyaki.',47,2,37),

(21, 'NB07','Udon (うどん)',3,'images/nb_7.jpg',70000,'Udon là loại mì sợi to, mềm và trắng, được dùng với nước dùng nóng hoặc lạnh.
Nước dùng thanh nhẹ, có thể ăn kèm tempura, trứng, rong biển, hành lá.
Thích hợp cho cả ngày hè lẫn mùa đông.','Mì udon, nước dùng, hành lá.',47,3,37),

(22, 'NB08','Tonkatsu (とんかつ)',3,'images/nb_8.jpg',100000,'Tonkatsu là món thịt heo tẩm bột chiên giòn, cắt lát và ăn kèm cơm trắng, bắp cải bào và sốt katsu.
Vỏ ngoài giòn rụm, bên trong mềm ngọt.
Món ăn đơn giản nhưng rất được yêu thích tại Nhật.','Thịt heo phi lê, bột chiên xù, sốt katsu.',47,4,37),

(23, 'NB09','Miso Soup (味噌汁)',3,'images/nb_9.jpg',20000,'Canh miso là món súp truyền thống làm từ nước dashi và tương miso lên men.
Bên trong có rong biển, đậu phụ, hành lá và đôi khi thêm nấm hoặc nghêu.
Vị thanh nhẹ, thường xuất hiện trong mọi bữa ăn.','Miso, đậu phụ, rong biển.',47,3,37),

(24, 'NB10','Onigiri (おにぎり)',3,'images/nb_10.jpg',30000,'Onigiri là cơm nắm hình tam giác hoặc tròn, thường có nhân bên trong như cá ngừ, mận muối, rong biển.
Bọc rong biển bên ngoài để tiện cầm tay.
Là món ăn nhanh tiện lợi, phổ biến trong văn hóa Nhật.','Cơm, cá ngừ, rong biển, mận muối.',47,5,37),

(25, 'NB11','Gyudon (牛丼)',3,'images/nb_11.jpg',80000,'Gyudon là món cơm bò xào mặn ngọt, gồm thịt bò thái mỏng hầm với hành tây trong nước tương và mirin.
Thường ăn kèm gừng đỏ và trứng sống hoặc trứng lòng đào.
Món ăn nhanh, đầy đủ dinh dưỡng, rất phổ biến.','Cơm trắng, thịt bò, hành tây, nước tương.',47,5,37),

(26, 'NB12','Katsudon (カツ丼)',3,'images/nb_12.jpg',90000,'Katsudon là cơm trắng ăn kèm thịt heo chiên (tonkatsu) được nấu chung với trứng, hành và sốt ngọt mặn.
Tất cả được rưới lên cơm, tạo nên sự hòa quyện hương vị.
Là món ăn ngon và tiện lợi, thường ăn vào bữa trưa.','Thịt heo chiên, trứng, cơm, nước sốt.',47,4,37),

(27, 'NB13','Chawanmushi (茶碗蒸し)',3,'images/nb_13.jpg',40000,'Chawanmushi là món trứng hấp mịn như thạch, thường được hấp trong chén sứ.
Bên trong có tôm, nấm, đậu phụ, thịt gà hoặc hạt bạch quả.
Món ăn khai vị nhẹ nhàng, thanh tao và rất được ưa chuộng trong ẩm thực Nhật.','Trứng, nấm, tôm, nước dashi.',47,4,37),

(28, 'TQ01','Peking Duck (北京烤鸭)',2,'images/tq_1.jpg',350000,'Vịt quay Bắc Kinh nổi bật với lớp da giòn rụm và thịt mềm ngọt bên trong.
Thường được cuốn với bánh tráng mỏng, thêm hành lá và sốt đặc biệt.
Là món ăn truyền thống nổi tiếng, thể hiện tinh hoa ẩm thực Trung Hoa.','Vịt, mật ong, bánh tráng, sốt hoisin.',47,6,37),

(29, 'TQ02','Mapo Tofu (麻婆豆腐)',2,'images/tq_2.jpg',80000,'Đậu phụ non nấu với thịt băm và sốt cay nồng đặc trưng của Tứ Xuyên.
Món ăn mang hương vị tê cay nhờ tiêu hoa và ớt, đậm đà và cuốn hút.
Thường ăn cùng cơm trắng, rất bắt vị và ấm bụng.','Đậu phụ, thịt heo băm, tiêu Tứ Xuyên.',47,3,37),

(30, 'TQ03','Chow Mein (炒面)',2,'images/tq_3.jpg',80000,'Mì trứng xào giòn hoặc mềm với rau củ, thịt gà hoặc bò, đậm đà vị sốt.
Món ăn có màu sắc hấp dẫn và hương thơm lan tỏa.
Phổ biến trong các bữa ăn gia đình hoặc nhà hàng Hoa.','Mì trứng, thịt gà hoặc bò, cải thảo.',47,3,37),

(31, 'TQ04','Sweet and Sour Pork (糖醋里脊)',2,'images/tq_4.jpg',90000,'Thịt heo chiên giòn, phủ lớp sốt chua ngọt đậm đà, hơi dính nhẹ.
Kết hợp cùng ớt chuông và dứa tạo nên hương vị cân bằng hấp dẫn.
Là món rất được ưa chuộng ở cả phương Đông lẫn phương Tây.','Thịt heo, ớt chuông, thơm, giấm.',47,2,37),

(32, 'TQ05','Dumplings (饺子)',2,'images/tq_5.jpg',50000,'Bánh có vỏ mỏng với nhân thịt băm, rau củ, được hấp, chiên hoặc luộc.
Thường dùng trong các dịp lễ tết như Tết Nguyên đán.
Chấm với nước tương pha giấm, vị đậm đà và thơm ngon.','Bột mì, thịt heo, bắp cải.',47,4,37),

(33, 'TQ06','Kung Pao Chicken (宫保鸡丁)',2,'images/tq_6.jpg',80000,'Thịt gà cắt hạt lựu xào cùng ớt khô, đậu phộng và nước sốt cay ngọt.
Món ăn có vị tê cay đặc trưng và độ giòn của đậu phộng rất hấp dẫn.
Nguồn gốc từ Tứ Xuyên, rất nổi tiếng trên toàn thế giới.','Thịt gà, ớt khô, đậu phộng, nước tương.',47,3,37),

(34, 'TQ07','Wonton Soup (云吞汤)',2,'images/tq_7.jpg',50000,'Canh hoành thánh nhẹ nhàng với nước dùng trong và vị ngọt thanh.
Bên trong hoành thánh là nhân thịt băm hoặc tôm băm nhuyễn.
Thường ăn khai vị hoặc bữa sáng nhẹ nhàng, dễ tiêu hóa.','Hoành thánh, nước dùng xương, hành lá.',47,4,37),

(35, 'TQ08','Xiaolongbao (小笼包)',2,'images/tq_8.jpg',50000,'Bánh bao nhỏ có phần nước súp nóng hổi bên trong lớp vỏ mỏng mềm.
Nhân thường làm từ thịt heo hoặc cua, hấp trong xửng tre.
Khi ăn cần cẩn thận vì phần nước rất nóng và đậm đà.','Bột mì, thịt heo, gelatin nước dùng.',47,3,37),

(36, 'TQ09','Pineapple Fried Rice (菠萝炒饭)',2,'images/tq_9.jpg',70000,'Cơm chiên với trứng, rau củ, thịt và dứa tạo vị chua ngọt cân đối.
Món ăn thơm lừng, đôi khi được phục vụ trong nửa quả dứa rỗng ruột.
Màu sắc bắt mắt, thích hợp cho cả trẻ em lẫn người lớn.
','Cơm, trứng, thơm, tôm hoặc thịt gà.',47,3,37),

(37, 'TQ10','Spring Rolls (春卷)',2,'images/tq_10.jpg',40000,'Cuốn nhân thịt, miến và rau được chiên giòn vàng ươm bên ngoài.
Phục vụ cùng nước chấm chua ngọt hoặc nước mắm pha.
Là món khai vị truyền thống được yêu thích khắp châu Á.','Bánh tráng, thịt heo, miến, cà rốt.',47,2,37),

(38, 'TQ11','Char Siu (叉烧肉)',2,'images/tq_11.jpg',90000,'Thịt heo được ướp ngọt, nướng đỏ rực thơm lừng và bóng đẹp.
Bề mặt cháy xém nhẹ, bên trong mềm và thấm đẫm gia vị.
Thường dùng làm món chính hoặc ăn kèm mì và cơm.','Thịt vai heo, xì dầu, mật ong, ngũ vị.',47,4,37),

(39, 'TQ12','Hot Pot (火锅)',2,'images/tq_12.jpg',200000,'Lẩu kiểu Trung có thể là cay (Tứ Xuyên) hoặc thanh nhẹ, với nước dùng sôi liu riu tại bàn.
Thực khách tự nhúng rau, thịt, hải sản tùy thích.
Không khí ăn lẩu vui vẻ, thích hợp cho các buổi tụ họp.','Nước lẩu, thịt bò/heo, rau, nấm.',47,5,37),

(40, 'TQ13','Congee (粥)',2,'images/tq_13.jpg',40000,'Cháo gạo nấu loãng, mềm mịn, thường ăn sáng hoặc khi cần món nhẹ bụng.
Có thể kết hợp trứng bắc thảo, thịt băm, gừng, hoặc hải sản.
Món ăn thanh đạm, dễ tiêu và giàu dinh dưỡng.','Gạo, trứng bắc thảo, thịt heo hoặc tôm.',47,2,37);





/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
