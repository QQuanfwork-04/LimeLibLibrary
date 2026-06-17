-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 20, 2025 at 10:23 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `limeleaf_lib_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `authors`
--

CREATE TABLE `authors` (
  `author_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `Bio` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `authors`
--

INSERT INTO `authors` (`author_id`, `name`, `image`, `Bio`) VALUES
(1, 'Nguyễn Nhật Ánh', 'author_img/a1.jpg', 'Nguyễn Nhật Ánh (sinh ngày 7 tháng 5 năm 1955) là một nam nhà văn người Việt Nam. Được xem là một trong những nhà văn hiện đại xuất sắc nhất Việt Nam hiện nay, ông được biết đến qua nhiều tác phẩm văn học về đề tài tuổi trẻ. Nhiều tác phẩm của ông được nhiều thế hệ độc giả yêu mến và giới chuyên môn đánh giá cao, được chuyển thể thành phim và kịch nói.\n\nÔng lần lượt viết về sân khấu, phụ trách mục tiểu phẩm, trang thiếu nhi và bình luận thể thao trên báo Sài Gòn Giải Phóng số chủ nhật với các bút danh Chu Đình Ngạn, Đông Phương Sóc, Sóc Phương Đông. Ngoài ra, ông còn phụ trách mục Vườn Hồng của nhật báo Thanh Niên, giải đáp các thắc mắc về tình yêu, dưới bút danh Anh Bồ Câu.'),
(2, 'Trác Nhã', 'author_img/a2.jpg', 'Trác Nhã là Thạc sĩ Tâm lí học trường Đại học Sư phạm Bắc Kinh. Và tất nhiên cô cũng là một tác giả khá nổi tiếng tại Trung Quốc cũng như Việt Nam và một số quốc gia trong khu vực.'),
(3, 'Lê Minh Trí', 'author_img/a3.jpg', 'Tác giả sách Oracle 8 database for windows NT'),
(4, 'Mễ Mông', 'author_img/a4.jpg', 'Mễ Mông là tác giả nổi tiếng viết sách Self-help người Trung Quốc, được mệnh danh là “Nữ hoàng truyền cảm hứng”'),
(6, 'Ashlee Vance', 'author_img/a6.jpg', 'Ashlee Vance Sinh năm 1977 là nhà báo chuyên phụ trách mục kinh doanh của tạp chí Bloomberg Businessweek, chuyên viết trong lĩnh vực kinh doanh và công nghệ với các tác phẩm về những công ty lớn như IBM, HP, Intel, Dell. Cuốn sách Elon Musk – Tesla, SpaceX & sứ mệnh tìm kiếm không gian ngoài sức tưởng tượng là cuốn sách nổi tiếng nhất của Vance, được xuất bản ngày 19 tháng 5 năm 2015'),
(7, 'Cao Minh', 'author_img/a7.jpg', 'Cao Minh được biết đến là một tác giả hết mình trên từng tác phẩm, tâm huyết thật nhiều trong nghề nghiệp và đặc biệt là có một trí tuệ “khác người”…\r\nCao Minh luôn tự xưng mình là người quan sát xã hội khách quan, nghe có chút tự cao nhưng những tác phẩm của ông đã cho chúng ta thấy rằng điều đó hoàn toàn xác đáng. Các tác phẩm của ông, dù thuần tâm lý như “Sổ tay nhà thôi miên”, dù hack não đến choáng ngợp như “Thiên tài bên trái kẻ điên bên phải”, hay rùng rợn kì ảo như “Thiên hồn”, cũng đều có chung một điểm: thể hiện cái tâm của người viết sách, chỉn chu từng chi tiết,mài giũa từng câu từ, và luôn bộc lộ những suy nghĩ, chiêm nghiệm của chính tác giả về cuộc đời và con người.'),
(8, 'Nguyễn Đình Thúc', 'author_img/a8.jpg', 'Tác giả Trí Tuệ Nhân Tạo – Lập Trình Tiến Hoá'),
(9, 'Houbing Herbert Song', 'author_img/a9.jpg', 'Houbing Herbert Song is the Co-Editor-in-Chief of IEEE Transactions on Industrial Informatics (TII)[1] and the Director of the Security and Optimization for Networked Globe Laboratory (SONG Lab)[2] at the University of Maryland, Baltimore County in Baltimore, USA. He received a Ph.D. degree in Electrical Engineering from the University of Virginia in 2012'),
(10, 'Jim Al-Khalili', 'author_img/a10.jpg', 'Tác giả sách Thế Giới Sẽ Ra Sao?'),
(11, 'Nguyễn Chính Cương', 'author_img/a11.jpg', 'Tác giả sách Giáo trình phương pháp tính và tin học chuyên ngành\r\n'),
(12, 'Bộ Thông Tin Và Truyền Thông', 'author_img/a12.jpg', 'Tài Liệu Những Điều Cần Biết Về Nghề Công Nghệ Thông Tin'),
(13, 'Võ Duy Tuấn', 'author_img/a13.jpg', 'Tác giả sách Python Rất Là Cơ Bản'),
(14, 'Nguyễn Văn Ba', 'author_img/a14.jpg', 'tác giả sách Phân tích và thiết kế hệ thống thông tin\r\n'),
(15, 'Phạm Hữu Khang', 'author_img/a15.jpg', 'tác giả sách Sql Server 2005 Lập Trình T-Sql'),
(16, 'Nhiều tác giả', 'author_img/a16.jpg', ''),
(17, 'Hội Đồng Thẩm Phán Tòa Án Nhân Dân Tối Cao', 'author_img/a17.jpg', ''),
(18, 'Tô Hoài', 'author_img/a18.jpg', 'Tô Hoài là một nhà văn Việt Nam được tặng Giải thưởng Hồ Chí Minh về Văn học Nghệ thuật năm 1996. Ông là Tổng Thư ký đầu tiên của Hội Nhà văn Việt Nam. Dế Mèn phiêu lưu ký là tác phẩm được nhiều người biết nhất của ông dành cho thiếu nhi.'),
(19, 'Justin Bariso', 'author_img/a19.jpg', 'Justin Bariso is an author, speaker, consultant, and one of Inc.com\'s most popular columnists. His thoughts on leadership, management, and emotional intelligence have been featured by TIME, CNBC, and Forbes, among others.'),
(20, 'Park Seung Oh', 'author_img/a20.jpg', 'Park Seung Oh là một người thầy và diễn giả nổi tiếng, từng làm việc tại các công ty như Hãng điện tử LG, Midasit, và Viện nghiên cứu Carnegie, đồng thời là tác giả của các cuốn sách như \"Vẫn ổn thôi, kể cả khi bạn không có ước mơ\"'),
(21, 'Makoto Shinkai', 'author_img/a21.jpg', 'tác giả sách Truyện tranh Nàng và con mèo của nàng'),
(22, 'Kim Khánh', 'author_img/a22.jpg', 'Kim Khánh là bút danh của họa sĩ Nguyễn Văn Hương. Ông còn một bút danh khác là Thiên Kim nhưng độc giả thường nhớ đến ông với tên Kim Khánh. Ông nổi tiếng với các tác phẩm truyện tranh giáo dục dành cho mọi lứa tuổi.');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `book_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `author_id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `book_image` varchar(255) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `status` enum('available','borrowed','unavailable') DEFAULT 'available',
  `views` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `rating_count` int(11) NOT NULL DEFAULT 0,
  `rating_avg` float NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`book_id`, `title`, `author_id`, `category_id`, `description`, `book_image`, `quantity`, `status`, `views`, `created_at`, `rating_count`, `rating_avg`) VALUES
(1, 'Thiên Tài Bên Trái, Kẻ Điên Bên Phải', 7, 2, 'NẾU MỘT NGÀY ANH THẤY TÔI ĐIÊN, THỰC RA CHÍNH LÀ ANH ĐIÊN ĐẤY!Hỡi những con người đang oằn mình trong cuộc sống, bạn biết gì về thế giới của mình? Là vô vàn thứ lý thuyết được các bậc vĩ nhân kiểm chứng, là luật lệ, là cả nghìn thứ sự thật bọc trong cái lốt hiển nhiên, hay những triết lý cứng nhắc của cuộc đời?', 'uploadimg/s1.jpg', 5, 'available', 268, '2025-08-18 21:13:29', 2, 4),
(2, 'Oracle 8 database for windows NT', 3, 1, 'Tài liệu này mô tả tất cả các đặc trưng của Oracle server, một cách Oracle server thực hiện chức năng và đặt nền tảng khái niệm về nhiều thông tin thực tế trong các tài liệu hướng dẫn Oracle server khác.\r\nOracle8 và Oracle8 Enterprise Edition\r\nOracle8 Concepts gồm những thông tin mô tả các đặc trưng và tính năng của các sản phẩm Oracle8 và Oracle8 Enterprise Edition. Oracle8 và Oracle8 Enterprise Edition có các đặc trưng cơ bản. Tuy nhiên, nhiều đặc trưng cao cấp chỉ có thể có trong Enterprise Edition, và một số trong các đặc trưng này được tùy chọn. Thí dụ, dùng tính năng đối tượng, bạn phải có Enterprise Edition và Objects Option.\r\nĐể có những thông tin về những khác biệt giữa Oracle8 và Oracle8 Enterprise Edition, các đặc trưng và các tùy chọn bạn có thể sử dụng, xem Getting to know Oracle và Oracle8 Enterprise Edition.', 'uploadimg/s2.jpg', 15, 'available', 761, '2025-08-24 16:17:53', 0, 0),
(3, 'Tesla, SpaceX Và Sứ Mệnh Tìm Kiếm Một Tương Lai Ngoài Sức Tưởng Tượng', 6, 1, 'Trong cuốn Elon Musk: Tesla, SpaceX và sứ mệnh tìm kiếm một tương lai ngoài sức tưởng tượng nhà báo công nghệ kỳ cựuAshlee Vance đã mở cánh cửa đầu tiền nhìn vào cuộc sống phi thường của doanh nhân táo bạo nhất thung lũng Silicon. Được viết với độc quyền tiếp cận Musk, gia đình và bạn bè anh, cuốn sách lần theo cuộc hành trình của doanh nhân này, từ thuở nhỏ được nuôi dạy ở Nam Phi đến khi lên đến đỉnh cao của giới kinh doanh toàn cầu. Vance dành hơn 30 giờ trò chuyện với Musk và phỏng vấn gần 300 người để kể những câu chuyện đầy biến động về các công ty đang làm thay đổi thế giới mà Musk thành lập: PayPal, Tesla Motors, SpaceX và SolarCity, và để mô tả một người đàn ông đã tạo sức sống mới cho ngành công nghiệp Mỹ và thổi bùng tinh thần đổi mới ở một cấp độ khác, trong khi cũng tạo nên không ít kẻ thù trên con đường đó.\r\n\r\nVance dùng câu chuyện cuả Musk để khám phá một trong những câu hỏi trọng tâm trong thời đại của chúng ta: liệu quốc gia của những nhà phát minh sáng chế, thế lực đã dẫn dắt thế giới hiện đại suốt một thế kỷ có còn trụ nổi trong kỷ nguyên cạnh tranh toàn cầu khốc liệt? Anh khẳng định rằng Musk – một trong những nhận vật dị thường và ấn tượng nhất lịch sử kinh doanh Mỹ- là một sự hòa trộn đương đại của những nhà sáng chế huyền thoại và những nhà công nghiệp như Thomas Edison, Henry Ford, Howard Hughes và Steve Jobs. Hơn bất cứ doanh nhân nào khác, Musk cống hiến toàn bộ năng lượng và cược toàn bộ tương lai của anh cho việc kiến tạo một tương lai giàu mạnh và rộng mở cho thời hoàng kim của khoa học viễn tưởng.', 'uploadimg/s3.jpg', 25, 'available', 1067, '2025-08-24 16:50:45', 1, 5),
(4, 'Trí Tuệ Nhân Tạo – Lập Trình Tiến Hoá', 8, 1, 'MỞ ĐẦU : Cấu trúc dữ liệu + Thuật giải di truyền = Chương trình tiến hoá\r\nPhần 1 : Thuật Giải Di Truyền\r\nChương 1: Thuật Giải Di Truyền – Các khái niệm cơ bản\r\n1.1. Tối ưu hàm một biến\r\n1.2. Thế tiến thoái lưỡng nan của tù nhân.\r\n1.3. Bài toán Người Du Lịch\r\n1.4. Thuật giải leo đồi, mô phỏng việc luyện thép và di truyền\r\n1.5. Kết luận\r\nChương 2 : Thuật giải di truyền – Cơ chế thực hiện\r\nChương 3 : Thuật giải di truyền – Nguyên lý hoạt động\r\nPhần 2 : Tối Ưu Số\r\nChương 4 : Biểu diễn nhiễm sắc thể cho bài toán tối ưu số\r\n4.1. Mô tả bài toán\r\n4.2. Hai cài đặt thử nghiệm\r\n4.3. Thử nghiệm\r\n4.4. Hiệu quả về thời gian\r\n4.5. Kết luận\r\nCHƯƠNG 5 : Bàn thêm về phép đột biến không đồng bộ\r\n5.1. Các trường hợp thử nghiệm\r\n5.2. Chương trình tiến hóa giải bài toán tối ưu hóa số\r\n5.3. Thử nghiệm và kết quả\r\n5.4. Chương trình tiến hóa với các phương pháp khác\r\n5.5. Kết luận', 'uploadimg/s4.jpg', 17, 'available', 260, '2025-08-24 17:36:54', 0, 0),
(5, 'Thành phố thông minh – nền tảng, nguyên lý và ứng dụng', 9, 1, 'Thế giới đang đẩy mạnh phát triển và ứng dụng các thành tựu của Cách mạng công nghiệp lần thứ tư mà nền tảng là Interne kết nổi vạn vật (Internet of Things – loT), dữ liệu lớn (Fig Data), robt và trí tuệ nhân tạo (Artificial Intelligence – Al), điện toán di động cảm biến mọi lúc mọi nơi, hệ thống kết nối thực – ảo, giúp cho năng suất lao động tăng lên nhanh chóng, cơ cấu lao động biến động mạnh, chất lượng cuộc sống được nâng cao,… nhưng đồng thời cũng đặt ra nhiều thách thức mới đối với phương thức quản lý, lãnh đạo của các quốc gia, doanh nghiệp\r\nTrong bối cảnh của Cách mạng công nghiệp lần thứ tư, xây dựng và phát triển thành phố thông minh (Smart City) đang là vấn đề được ưu tiên cho nghiên cứu và phát triển trên phạm vi toàn cầu. Thành phố thông minh là kết quả tất yếu, đồng thời là công cụ, phương tiện để đạt tới các mục tiêu tốt đẹp của các đô thị và cư dân của mình: là thành phố có giá trị, thành phố đáng sống, thân thiện, có khả năng phục hổ sau các thảm họa, khủng hoảng và phát triển bền vững. Kế hoạch xây dựng thành phố thông minh trên khắp thế giới đang chuyển từ bản vẽ thành hiện thực. Chúng mở ra những cơ hội phát triển mới trong một số lĩnh vực, như tăng trưởng kinh tế, kết cấu hạ tầng, giao thông vận tải môi trường, chăm sóc sức khỏe, năng lượng… Xu hướng này không chỉ tạo ra những cơ hội đáng kể mà còn đặt ra nhiều thách thức. Giải quyết các thách thức trong việc tạo dựng, thiết lập, gia tăng sự hiểu biết về thiết kê, điều chỉnh và quản lý các thành phố thông minh một cách trí tuệ và hiệu quả là vấn đề cần thiết.', 'uploadimg/s5.jpg', 57, 'available', 1064, '2025-08-24 17:52:18', 0, 0),
(6, 'Tôi thấy hoa vàng trên cỏ xanh', 1, 7, 'Tôi thấy hoa vàng trên cỏ xanh” là cuốn nhật ký về cuộc sống thường ngày của Thiều, một cậu bé học sinh sống ở một vùng quê nghèo. Thiều có một em trai tên là Tường, và họ thường xuyên gây ra rắc rối cho bố mẹ. Trong hai anh em, Tường là một cậu bé hiền lành, thích đọc sách và luôn ngưỡng mộ anh trai của mình. Cuốn sách còn kể về mối quan hệ của hai anh em với bạn bè cùng lớp và những người dân trong làng. Sự thay đổi đến khi nhà của bạn Mận, một bạn cùng lớp với Thiều, bị cháy. Và ba của Mận được cho rằng đã chết trong đám cháy. Mận buộc phải chuyển đến sống tạm thời tại gia đình Thiều. Trong thời gian đó, Thiều đã trải qua những rung động đầu đời của một cậu bé mới lớn. Một thời gian sau, Mận biết ba mình còn sống và mẹ sắp được thả ra sau một khoảng thời gian đi tù. Tuy nhiên, sự ghen tức trong lòng Thiều đối với mối quan hệ của Tường và Mận đã tăng lên theo thời gian. Thiều liên tiếp có những hành động gây hối hận sau đó. Một biến cố khác xảy ra khi cơn lũ tới, khiến làng của họ bị ngập nước và đối mặt với đói kém và mất mùa. Sự hẹp hòi và đố kỵ trong lòng Thiều khiến cậu hiểu lầm và gây thương tích cho em trai mình. Cuối cùng, câu chuyện tiết lộ rằng Mận được mẹ đón lên thành phố để tìm cha, và Tường cũng dần khỏi bệnh và bắt đầu đi lại. Thiều và Mận cùng nhau khám phá bí mật về một công chúa.', 'uploadimg/s6.jpg', 75, 'available', 2644, '2025-08-24 17:57:02', 5, 5),
(7, 'Tôi là Bêtô', 1, 7, '“Tôi là Bêtô” xoay quanh những câu chuyện của chú cún Bêtô trong cuộc sống thường nhật với những con cún khác trong gia đình chị Ni. Nhà văn Nguyễn Nhật Ánh đều để cho chú cún Bêtô tự hóa thân kể lại những câu chuyện của mình. Cứ như thế, dòng chảy ký ức của chú cún Bêtô hồn nhiên xuyên suốt cả tác phẩm. Ngay từ trang đầu tiên của cuốn sách, nhà văn Nguyễn Nhật Ánh đã để cho chú cún Bêtô hồn nhiên tự giới thiệu về bản thân mình. “Tên tôi là Bêtô. Đó là cái tên chị Ni đặt cho tôi. Đúng ra, cái tên ban đầu là Bêbêtô. Bạn có biết Bêbêtô là gì không? Chắc bạn nghĩ đó là một loại củ cải? Trật lất rồi, bạn ơi. Đó là tên của một cầu thủ đội Brazil.”', 'uploadimg/s7.jpg', 41, 'available', 204, '2025-08-24 17:59:01', 0, 0),
(8, 'Khéo ăn nói sẽ có được thiên hạ', 2, 4, 'Có câu nói: “Hài hước là phẩm chất tuyệt đẹp”. Trong cuộc sống, chúng ta khó tránh khỏi những tình huống bối rối, những xung đột, tranh cãi, nhiều người không biết giải quyết thế nào. Lúc này, ngôn ngữ hài hước sẽ phát huy sức mạnh – giúp bạn hóa giải căng thẳng, xóa bỏ hiểu nhầm, mang lại hiệu quả bất ngờ.\r\n\r\nHài hước kéo mọi người lại gần nhau. Yếu tố hài hước tạo nên sự đồng cảm giữa con người với con người vì những người hài hước thường nghĩ tốt về người khác và có thể giao tiếp thân thiện với mọi người. Trò chuyện với những người hài hước rất dễ chịu. Sự hài hước sẽ khiến con người đồng cảm bằng cả trái tim. Đôi khi, sự hài hước chính là phương thuốc hóa giải sự thù ghét.', 'uploadimg/s8.jpg', 20, 'available', 125, '2025-08-24 18:10:00', 0, 0),
(9, 'Sống thực tế giữa đời thực dụng', 4, 4, 'Nếu bạn đã quá nhàm chán với lối diễn đạt khô khan mang tính lý thuyết cứng nhắc của phần nhiều các sách kỹ năng hiện nay thì bạn có thể “thổi một làn gió mới cho tâm hồn mình” bằng việc đọc cuốn sách SỐNG THỰC TẾ GIỮA ĐỜI THỰC DỤNG của nữ biên kịch người Trung Quốc – Mễ Mông. Mễ Mông là tác giả nổi tiếng viết sách Self-help người Trung Quốc, được mệnh danh là “Nữ hoàng truyền cảm hứng”. “Sống thực tế giữa đời thực dụng” được dịch và xuất bản năm 2018. Khác với những cuốn sách khác, tác giả không giảng giải về những kỹ năng sống một cách khoa trương mà cô sẽ giãi bày về câu chuyện của cuộc đời cô một cách chân thực nhất, sống động nhất rồi từ đó cô rút ra bài học cho chính mình và cho mọi người. Giọng văn của cô không lai láng, mà rất dứt khoát, bộc trực thậm chí có phần bốp chát, châm biếm.', 'uploadimg/s9.jpg', 27, 'available', 1842, '2025-08-25 17:09:01', 6, 5),
(11, 'Thế Giới Sẽ Ra Sao?', 10, 1, 'Bạn đã sẵn sàng với chiếc xe đạp tự sửa chữa chưa?Sách tâm lý\r\n\r\nVậy còn viên thuốc mà uống xong bạn sẽ không bao giờ muộn phiền nữa thì sao?\r\n\r\nBạn muốn sống trong không gian hay trong một thế giới mà thuốc thang được điều chỉnh theo ADN của riêng bạn?\r\n\r\nCó lẽ bạn sẽ dần quen với quyền lực ngày một lớn của trí tuệ nhân tạo.\r\n\r\nTrong Thế giới rồi sẽ ra sao? 18 nhà khoa học và chuyên gia sẽ khám phá những gì đang chuẩn bị xảy đến với nhân loại. Những chủ đề của họ trải dài từ những thứ trừu tượng (điện toán lượng tử và sinh học tổng hợp) tới những thứ cốt yếu (biến đổi khí hậu và năng lượng) tới những thứ thực sự thuộc về tương lai (du hành thời gian và dịch chuyển tức thời). Và cùng với đó, họ sẽ chỉ cho chúng ta thấy làm thế nào để tái cấu trúc xã hội sau tận thế, và một quả trứng rùa ốp lết sẽ dạy cho chúng ta những gì về việc cứu lấy hành tinh này.\r\n\r\nVật lý làm bạn bối rối? Bạn sẽ không bao giờ bối rối nữa sau khi đọc xong cuốn sách ngập tràn những hiện tượng, thí nghiệm lý thú này.', 'uploadimg/s11.jpg', 11, 'available', 111, '2025-08-25 17:16:13', 2, 5),
(12, 'Giáo trình phương pháp tính và tin học chuyên ngành\n', 11, 1, 'Trong quá trình nghiên cứu, học tập các môn học chuyên ngành Vật lí, chúng ta thường gặp phải một số khó khăn khi tính toán như: Tính một tích phân không ở dạng thông thường, giải một phương trình vi phân nhiều ẩn, biến đổi một biểu thức vật lí có dạng toán học phức tạp, nghiên cứu một hệ vật lí giả định… Việc này rất tốn công sức và không phải lúc nào cũng có thể thu được những kết quả tường minh. Vì vậy, đỏi hỏi chúng ta phải sử dụng phương pháp tính số, mô phỏng,… từ đó có thể tìm lại các kết quả ở dạng gần đúng với sai số nằm trong giới hạn cho phép. Để làm được điều đó thì ngoài những kiến thức chuyên ngành tốt đòi hỏi chúng ta phải có kiến thức về phương pháp tính số và các lĩnh vực khoa học tính toán mô phỏng.\r\nCùng với sự phát triển nhanh chóng của ngành Công nghệ thông tin, việc sử dụng máy tính và các phần mềm chuyên dụng đã và dang là xu thế tất yếu của các ngành khoa học tính toán nói chung và ngành Vật lí học nói riêng. Thực tế chỉ ra rằng, việc sử dụng máy tính điện tử trong nghiên cứu, học tập vật lí đã đem lại những thành tựu vô cùng quan trọng. Điều này được thể hiện ở việc ứng dụng máy tính trong rất nhiều chuyên ngành, nhiều lĩnh vực khác nhau của vật lí như: Vật lí lí thuyết, Thiên văn, Vật lí chất rắn… nhằm hỗ trợ cho việc tính toán và đo đạc i chính xác, xây dựng các mô hình lí thuyết, mô phỏng, dự đoán các hiện tượng và hỗ trợ thí nghiệm… Việc sử dụng máy tính nhằm hỗ trợ quá trình nghiên cứu đã trở nên phổ biến đối với công tác nghiên cứu khoa học trong nước và trên thế giới.', 'uploadimg/s12.jpg', 14, 'available', 18, '2025-08-25 17:19:59', 0, 0),
(13, 'Tài Liệu Những Điều Cần Biết Về Nghề Công Nghệ Thông Tin', 12, 1, 'Chúng ta đang sống trong thời kỳ của kỷ nguyên kỹ thuật số gắn liền với những đột phá về công nghệ, trong đó công nghệ thông tin (CNTT) đóng vai trò là công nghệ cốt lõi. CNTT không chỉ là một ngành kinh tế mà còn là động lực quan trọng để giúp các ngành khác phát triển. Trong tương lai, cách sống, làm việc, sản xuất của con người sẽ được thay đổi mạnh mẽ. Công nghệ mới sẽ sắp xếp lại thị trường lao động, nhiều việc làm truyền thống sẽ mất đi, nhiều công việc mới, cơ hội mới sẽ xuất hiện thay thế.\r\n\r\nVậy cần phải chuẩn bị những gì để đáp ứng với những cơ hội và thử thách mới? Ai trong chúng ta cũng có ước mơ, hoài bão riêng. Để đạt được những mục tiêu ấy, bạn cần phải nỗ lực rất nhiều trên hành trình làm giàu vốn kiến thức của bản thân, để chọn ra một hướng đi đúng đắn nhất, hiện thực hóa ước mơ, hoài bão làm chủ công nghệ của CNTT Việt Nam.', 'uploadimg/s13.jpg', 37, 'available', 86, '2025-08-25 17:23:49', 0, 0),
(14, 'Python Rất Là Cơ Bản', 13, 1, 'Python Rất Là Cơ Bản – Võ Duy Tuấn\r\n\r\nĐây là tài liệu hữu ích cho những ai đang quan tâm đến việc ứng dụng Python vào công việc và xử lý hiện tại. Mời các bạn cùng tham khảo. Giới thiệu Hiện nay, Python là một trong những ngôn ngữ lập trình đang được chú ý bởi tính đa dạng về ứng dụng, thư viện phong phú và cộng đồng đông đảo. Đã làm việc với PHP 10 năm, và có những tác vụ mà PHP khó mà thực hiện tối ưu được, khiến mình phải tiếp cận với Python trong giai đoạn này. Cuốn sách nhỏ này được viết trong quá trình mình bắt đầu học Python.', 'uploadimg/s14.jpg', 23, 'available', 58, '2025-08-25 17:26:27', 0, 0),
(15, 'Phân tích và thiết kế hệ thống thông tin\r\n', 14, 1, 'Phân tích và thiết kế ( PT & TK) là những phân việc cực kỳ quan trọng trong quá trình xây dựng một hệ thống tin học.\r\nCuốn sách trình bày một loạt các phương pháp PT & TKkinh điển : Phương pháp SA dùng cho phân tích chức nǎng, phương pháp E/A và mô hình quan hệ dùng cho phân tích dữ liệu, phương pháp SART dùng cho phân tích động thái và phương pháp SD dùng cho thiết kế hệ thống. Chúng sẽ được vận dụng bổ sung cho nhau, vì mỗi phương pháp đó chỉ là đề cập một phương diện của quá trình PT & TK. Mặt khác chúng hoàn toàn thích ứng được với nhau vì chúng nhất quán trong xu hướng phân tích trên xuống. Các phương pháp này là dể hiểu, dễ dùng, hơn nữa đã được thử thách qua thời gian, và cho đến nay vẫn được vận dụng trong một hệ thống lớn và quen thuộc như ORACLE.', 'uploadimg/s15.jpg', 75, 'available', 208, '2025-08-25 17:28:42', 0, 0),
(16, 'Sql Server 2005 Lập Trình T-Sql', 15, 1, 'SQL Server 2005 cung cấp nhiều tính năng mới giúp cho bạn dễ dàng xây dựng cơ sở dữ liệu trên nền Windous phục vụ cho quân lý hay kinh doanh thương mại điện tử SQL Server 2005 giới thiệu các dịch vụ mới giúp cho nhà quản trị cơ sở dữ liệu hay lập trình ứng dụng có thể phát triển hệ cơ sở dữ liệu quan hệ để phục vụ cho việc lưu trữ, kết hợp, phân tán, liên kết, trao đổi dữ liệu, tìm kiếm hay kết xuất dữ liệu theo định dạng mà nhà quản lý yêu cầu.\r\nCuốn sách cung cấp cho bạn những kiến thức cơ bản liên quan đến việc xây dựng cơ sở dữ liệu thực tế và sử dụng phát biểu SQL dạng DDL để định nghĩa đối tượng cơ sở dữ liệu, DML dùng để thao tác dữ liệu với chức năng cơ bản là thêm, xóa, cập nhật và trình bày.\r\nĐặc biệt giáo trình nhấn mạnh những tiện ích, dịch vụ mới, phát biểu SQL, mệnh đề và từ khóa đặc biệt, kiểu dữ liệu tiện dụng mà phiên bản SQL Server 2000 chưa có như: Kiểu dữ liệu Xm char(max), varchar(max), đa dạng hóa mệnh đề TOP OUTPUT, WRITE, WITH, ORDER và OVER, biểu thức bảng.', 'uploadimg/s16.jpg', 24, 'available', 48, '2025-08-25 17:33:16', 0, 0),
(17, 'Tìm Hiểu Về Luật An Ninh Mạng', 16, 3, 'Nội dung cuốn sách được kết cấu thành 5 phần: Phần I: Tổng quan về Luật An ninh mạng năm 2018. Phần II: Những nội dung cơ bản của Luật An ninh mạng năm 2018. Phần III: Trách nhiệm của các cá nhân, tổ chức trong bảo vệ an ninh mạng. Phần IV: Một số nội dung Nhân dân, doanh nghiệp quan tâm trong Luật An ninh mạng năm 2018. Phần V: Một số vấn đề đặt ra khi triển khai thi hành Luật An ninh mạng năm 2018 trong cơ quan, tổ chức.', 'uploadimg/s17.jpg', 0, 'unavailable', 7, '2025-08-25 17:35:38', 0, 0),
(18, 'Tuyển Tập Các Án Lệ (Do Hội Đồng Thẩm Phán Tòa Án Nhân Dân Tối Cao Công Bố)', 17, 3, 'Án lệ được hiểu là những lập luận, phán quyết trong bản án, quyết định đã có hiệu lực pháp luật của Tòa án về một việc cụ thể được Hội đồng thẩm phán Tòa án nhân dân tối cao lựa chọn và được Chánh án Tòa án nhân dân tối cao công bố là án lệ để các tòa án nghiên cứu, áp dụng trong xét xử.Sách tâm lý\r\n\r\nƯu điểm của án lệ là đề cập những vụ việc đã xảy ra trên thực tế nên nó thường phong phú, đa dạng hơn pháp luật thành văn. Án lệ góp phần bổ sung thiếu sót, lấp đi những lỗ hổng của pháp luật thành văn, mặt khác, với sự trợ giúp của án lệ, các vụ việc sẽ giải quyết được nhanh chóng, tiết kiệm thời gian và chi phí. Qua đó, bảo đảm việc áp dụng pháp luật thống nhất trong hoạt động xét xử của Tòa án.\r\n\r\nTiêu chí đặt ra để án lệ được áp dụng là bản án đó chứa đựng lập luận để làm rõ quy định của pháp luật còn có cách hiểu khác nhau; phân tích, giải thích các vấn đề, sự kiện pháp lý và chỉ ra nguyên tắc, đường lối xử lý, quy phạm pháp luật cần áp dụng trong một vụ việc cụ thể; có tính chuẩn mực; và có giá trị hướng dẫn áp dụng thống nhất pháp luật trong xét xử, bảo đảm những vụ việc có tình tiết, sự kiện pháp lý như nhau thì phải được giải quyết như nhau.', 'uploadimg/s18.jpg', 21, 'available', 421, '2025-08-25 17:38:14', 0, 0),
(19, 'Truyền Thuyết dân gian người Việt – Tập 1', 16, 7, 'Bộ sách tổng hợp văn học dân gian người Việt trướ và chủ yếu được biên soạn dành cho giới nghiên cứu. để đáp ứng nhu cầu của độc giả Viện khoa học Việt Nam đã ấn hành rộng rãi', 'uploadimg/s19.jpg', 38, 'available', 458, '2025-08-25 17:40:48', 0, 0),
(20, 'Truyền Thuyết dân gian người Việt – Tập 2', 16, 7, 'Truyền Thuyết dân gian người Việt – Tập 2', 'uploadimg/s20.jpg', 25, 'available', 359, '2025-08-25 17:42:50', 0, 0),
(21, 'Truyền Thuyết dân gian người Việt – Tập 3', 16, 7, 'Truyền Thuyết dân gian người Việt – Tập 3', 'uploadimg/s21.jpg', 17, 'available', 159, '2025-08-25 17:42:50', 0, 0),
(22, 'Truyền Thuyết dân gian người Việt – Tập 4', 16, 7, 'Truyền Thuyết dân gian người Việt – Tập 4', 'uploadimg/s22.jpg', 32, 'available', 125, '2025-08-25 17:42:50', 0, 0),
(23, 'Truyền Thuyết dân gian người Việt – Tập 5', 16, 7, 'Truyền Thuyết dân gian người Việt – Tập 5', 'uploadimg/s23.jpg', 52, 'available', 453, '2025-08-25 17:42:50', 0, 0),
(24, 'Truyện Tây Bắc', 18, 7, 'Cứu đất cứu mường\r\nPhải năm đất nước loạn lạc, núi lở sông cạn\r\nCuối đồng mường ta rậm cỏ, giặc Tây ác đóng\r\nNgọn suối mường ta cạn nước, giặc Thổ ác đóng (*)\r\nNgười trong mường ta phải đem nhau đi ăn rừng ở nương\r\nĐã bao nhiêu tháng\r\nCòn đến bao nhiêu năm\r\n(Bài hát tiếng dân tộc Mường ở châu Phù yên)\r\nCon chim kỳ xanh biếc, chân đỏ.\r\nÍt ai đã trông thấy chim kỷ, chỉ nghe tiếng nó thánh thót cao thấp như tiếng kèn gọi phường săn. Nghe tiếng, người ta bảo điềm lành.\r\nMột buổi sớm nghe tiếng chim kỳ cuốn dài theo gió từ khe Mong Mang đưa ra. Ai cũng như thấy mùa đông đương trở lại, có những điều tốt lành lại theo. Đấy là mùa gặt hái sắp tới.\r\nMùa gặt hái lại đã đến trên khu du kích.\r\nNhưng hai bên sườn núi trong các lũng** vẫn chỉ sừng sững một màu đá xám ngắt, không thấy đâu một', 'uploadimg/s24.jpg', 47, 'available', 658, '2025-08-25 18:14:58', 0, 0),
(25, 'Chuyện Nỏ Thần', 18, 7, 'Hai con voi thình lình nhô lên giữa làn nước đỏ xuộm trước lưỡi cát mỏng đầu bến. Nước nhếnh nhoáng như trát bùn đen nhánh lên mình voi. Không trông rõ được hai người cởi trần trùng trục, đen trũi, ngồi vắt vẻo trên lưng voi. Những ống chân voi đã nhấp nhô ngang mặt nước. Sóng sông ào ào xô vào theo. Đô Lỗ và Đô Nồi cưỡi voi qua sông chơi thăm cố Ông Trọng. Mới ít lâu không sang mà chỗ bến vào xóm nhà cố Ông Trọng, trông đã phong quang hẳn. Vừa như hôm nào, đưa Cao Lỗ ra bến, Ông Trọng bảo:\r\n“Rác rưởi quá! Rác rưởi quá! Chỗ người ở thì phải cơ ngơi ra hồn, không được hôi hám bề bộn hang cày cáo thế này”. Quả nhiên, hôm nay đã thấy đổi khác như lời Ông Trọng. Cả một vùng bãi khủyu sông Cái trước mặt, những cây gỗ mục mùa lũ trên ngược trôi về, năm này năm khác, đọng cao như gò. Bây giờ không còn vết tích đâu nữa. Phía trên mớm nước, chỉ thấy sum suê những bụi chuối lá, chuối mắn -tàu dày như chiếc mo cau, xanh ngắt, kéo ngang thân xuống, che những buồng chuối lá gân guốc, những buồng chuối mắn tròn mẫm. Quá vào trong, những bãi ngô, bãi dâu xanh rợn. Liên tiếp xa đến hút mắt vẫn chỉ một màu xanh xanh lẫn lộn những bãi khoai lang dây bò bề bộn như cỏ rối. Những dây lang nổi chằng chịt, lá khoai tốt như lá ráy. Phảng phất, phía bãi nào cũng nghe tiếng hát, tiếng kèn lá chuối trẻ con quấn thổi chơi\r\n– Mà không trông thấy người.', 'uploadimg/s25.jpg', 25, 'available', 351, '2025-08-25 18:17:05', 0, 0),
(26, 'Chiếc Áo Xường Xám Màu Hoa Đào', 18, 7, 'Chiếc Áo Xường Xám Màu Hoa Đào là một trong số ít những tập truyện viết về đời sống cơ cực, lay lắt, mù mịt, bị đàn áp nặng nề của các dân tộc miền núi Tây Bắc trước 1945. Tập truyện là quá trình vùng lên thoát khỏi xiềng xích đến với chân trời mới của những số phận bé mọn khao khát tự do. Với lối kể chuyện tự nhiên, giọng văn khi dửng dưng, khi đanh thép, lúc bùi ngùi, lúc lại đầy kịch tính, con người vùng cao với bao đau thương, bất hạnh đã được khắc họa rõ nét với những A Phủ, Hùng Vương, Mỵ, bà Ảng… Đặc biệt, đây là lần đầu tiên nỗi đau thương, cuộc sống bất công của người phụ nữ miền núi Tây Bắc được đề cập đến với cái nhìn đầy cảm thông và chia sẻ. Chiếc Áo Xường Xám Màu Hoa Đào gồm có:Đồng chí Hùng Vương Tào Lường Du kích huyện Đi dân công Xuống làng Cứu đất cứu mường Vợ chồng A Phủ Vượt Tây Côn Lĩnh Mùa hái bông Thào Mỵ kể chuyện đời mình Sầm Sơn Chiếc áo “xường xám” màu hoa đào', 'uploadimg/s26.jpg', 23, 'available', 638, '2025-08-25 18:17:05', 0, 0),
(27, 'Như là yêu', 16, 6, 'NHƯ LÀ YÊU! NHƯ LÀ YÊU! Mà lại là rất yêu. Là bìa sách trong veo với 2 bé, là cái chạm tay đầy cảm xúc trên bìa, là những chiếc máy bay giấy của tuổi thơ đầy mơ mộng… Bìa sách này mang thông điệp của cuốn sách một cách đầy đủ, rõ ràng và nó được chọn từ 6 giải pháp bìa mà các hoạ sỹ đã đưa ra.\r\nNHƯ LÀ YÊU! NHƯ LÀ YÊU! Thuở ban đầu đầy lưu luyến ấy được thể hiện bằng việc các “trưởng lão” nhường lại phần lớn cuốn sách cho các cây bút mới. Rất nhiều người lần đầu tiên được lựa chọn để lên sách. Ban Biên Soạn mong muốn cuốn sách này là bước khởi đầu cho việc phát triển một không gian văn chương mới cho các cây bút trẻ lớn lên từ chuyên mục đặc sản Teenstory của 2! Người Trẻ Việt. Họ chính là thế hệ tiếp nối mà chúng tôi tạm gọi là thế hệ thứ 3 của “nhà 2!”.', 'uploadimg/s27.jpg', 49, 'available', 964, '2025-08-25 18:20:37', 4, 4.25),
(28, 'Mẹ ơi, ở đâu con mới được an toàn?', 16, 2, 'Cuốn sách tập hợp những bài viết về các tình huống do cha mẹ, ông bà, thầy cô giáo, những người giám hộ, trông giữ trẻ vì một chút sơ ý, bất cẩn, tắc trách đẩy trẻ vào những tình thế nguy hiểm…\r\nTừ đó đưa ra những bài học, kinh nghiệm và kĩ năng để giúp những người trông giữ có ý thức hơn trong việc bảo vệ, chăm sóc trẻ và hướng dẫn trẻ tự bảo vệ mình. “Người lớn khác trẻ con ở chỗ có khả năng tính toán đến hệ quả trực tiếp và gián tiếp trước khi hành động. Cân nhắc lợi ích đạt được và rủi ro phải đối mặt. Sự cân nhác đó là sự thận trọng. Thiếu nó là bất cẩn.\r\nBởi thế, sự bất cẩn xét ở ý nghĩa này cũng là biểu hiện của sự chưa trưởng thành. Muốn cải thiện điều này phải cần đến cả gia đình, nhà trường và xã hội. Khi tiêu chuẩn an toàn trong đó có cả các tiêu chuẩn an toàn được ghi trong luật được nâng cao và thực thi, sự bất cẩn sẽ giảm đi”. Nguyễn Quốc Vương, Bất cẩn và sự chưa trưởng thành. “Chúng ta không đoán trước được bất trắc nhưng chúng ta có thể cùng con chuẩn bị kĩ lưỡng cho những bất trắc có thể xảy ra. Bằng việc để tâm đến con.\r\nBằng việc dạy con những kĩ năng tối thiểu. Giúp con trải nghiệm để cùng con xử lí những tình huống xấu. Cho con đi học kĩ năng cũng tốt nhưng nếu cha mẹ không cùng con trải nghiệm qua thì mọi thứ sẽ chỉ là kiến thức chết. Lũ trẻ gặp chuyện sẽ quên khuấy và đứng đờ ra gào khóc. Để tâm là thế. Là đi cùng con chứ không phải đi theo con hay sắp đặt đời con”. Nhà báo Hoàng Anh Tú, Có phải chúng ta ích kỉ quá lâu rồi', 'uploadimg/s28.jpg', 23, 'available', 566, '2025-08-25 18:24:09', 0, 0),
(29, 'Quy Định Xử Lý Kỷ Luật Đảng Viên Vi Phạm, Các Quy Chế Giám Sát Chất Vấn Trong Đảng Và Văn Bản Hướng Dẫn Thực Hiện', 16, 3, 'Cuốn sách giới thiệu toàn văn Quy định số 181-QĐ/TW, ngày 30/3/2013 của Bộ Chính trị về xử lý kỷ luật đảng viên vi phạm; Quyết định số 68-QĐ/TW, ngày 21/3/2013 ban hành Quy chế giám sát trong Đảng của Bộ Chính trị và Hướng dẫn số 06-HD/UBKTTW, ngày 20/6/2012 của Ủy ban Kiểm tra Trung ương hướng dẫn thực hiện Quy chế giám sát trong Đảng; Quyết định số 158-QĐ/TW, ngày 15/5/2008 ban hành Quy chế chất vấn trong Đảng của Bộ Chính trị và Hướng dẫn số 07-HD/UBKTTW, ngày 30/7/2012 của Ủy ban Kiểm traTrung ương hướng dẫn thực hiện chất vấn của cấp ủy viên tại các kỳ họp của Ban Chấp hành đảng bộ các cấp.', 'uploadimg/s29.jpg', 0, 'unavailable', 103, '2025-08-25 18:24:09', 0, 0),
(30, 'Kỷ Yếu Hội Thảo Khoa Học Quốc Gia Kinh Tế Truyền Thông: Lý Luận, Thực Tiễn Và Kinh Nghiệm', 16, 3, 'Kỷ yếu tập hợp hơn 100 bài tham luận của các chuyên gia, nhà khoa học, học viên từ các cơ quan, đơn vị, các cơ sở đào tạo trong và ngoài nước, làm rõ những vấn đề lý luận và thực tiễn, đề xuất và luận giải cơ sở khoa học của các định hướng, quan điểm, giải pháp về kinh tế truyền thông', 'uploadimg/s30.jpg', 13, 'available', 30, '2025-08-25 18:24:09', 0, 0),
(31, 'EQ – Trí thông minh xúc cảm trong công việc', 19, 2, 'Chương 1 Từ lý thuyết đến thực hành\r\nChương 2 Trong tầm kiểm soát\r\nChương 3 Thiết lập thói quen\r\nChương 4 Viên kim cương thô\r\nChương 5 Sự thật về đồng cảm\r\nChương 6 Sức mạnh của tầm ảnh hưởng\r\nChương 7 Xây dựng cầu nối\r\nChương 8 Góc khuất cảm xúc\r\nChương 9 Tiến về phía trước', 'uploadimg/s31.jpg', 32, 'available', 255, '2025-08-25 18:34:58', 0, 0),
(32, 'Vẫn ổn thôi, kể cả khi bạn không có ước mơ', 20, 2, 'Thật tốt, vì cuốn sách này đã được xuất bản. Ý tôi, “tốt” nghĩa là “tôi thực sự hài lòng” với cuốn sách này. Không biết từ bao giờ tôi đã tự coi mình là “Suối nguồn ước mơ”, “Chuyện gia đào tạo về ước mơ” và rồi sống cùng với cái tên “Nhà truyền giáo về ước mơ”. Thế nên thỉnh thoảng được tiếp cận với những cuốn sách dành cho thanh thiếu niên, tôi đều rất vui. Huống hồ lần này lại được viết lời giới thiệu cho một cuốn sách tuyệt vời như thế này, đối với tôi quả thật không vinh dự nào bằng. Trong lòng cảm thấy vừa vui mừng, vừa hạnh phúc như thể được gặp lại người bạn cũ vốn nhung nhớ từ lâu.\r\nCuốn sách kích thích trí tò mò ngay từ cái tên. Trong vài năm gần đây, “ước mơ” chính là từ khóa xuất hiện nhiều nhất ở các trường tiểu học, trung học cơ sở, trung học phổ thông và các phương tiện truyền hình. Như vậy đủ để ta hiểu “ước mơ” có tầm quan trọng như thế nào. Lý do ta nhắc đến “ước mơ” nhiều như vậy chính là bởi nó cần thiết đối với con em chúng ta. Nhưng tác giả của cuốn sách này lại đặt một cái tên bất thường: Vẫn ổn thôi, hể ca khi bạn không có ước mơ. Điều này càng khiến độc giả cảm thấy tò mò.', 'uploadimg/s32.jpg', 12, 'available', 1037, '2025-08-25 18:37:38', 5, 5),
(33, 'Nàng và con mèo của nàng', 21, 6, '“Mùa xuân chỉ vừa mới bắt đầu, hôm đó là một ngày mưa rả rích. Nàng đã thu nhận tôi.”\r\n\r\nXuân tới và nàng, cô gái vốn sống một mình đã gặp gỡ chú mèo ấy.\r\n\r\nNàng sống một mình, niềm vui của sự tự do song hành cùng nỗi cô độc. Qua cuộc sống thường nhật của nàng, chú mèo được đặt tên là Chobi dần hiểu biết về sự tồn tại của thế giới.\r\n\r\nMột cô gái và một chú mèo, thời gian của họ chậm rãi trôi qua, nhưng thế giới khắc nghiệt không ngừng dồn ép nàng…\r\n\r\nDưới góc nhìn của một chú mèo, Nàng và con mèo của nàng không đơn thuần là câu chuyện về chủ nhân và vật nuôi, mà còn khắc họa đặc biệt thành công cuộc sống chông chênh, đầy tình cảm của cô gái không tên nọ, và có lẽ cũng là đại diện cho một bộ phận những người trẻ khác trong thế giới hiện đại này.', 'uploadimg/s33.jpg', 27, 'available', 512, '2025-08-25 18:46:31', 0, 0),
(34, 'Trạng Quỳnh Tập 13: Chôn Văn', 22, 6, 'Trạng Quỳnh – Trạng Quỷnh là một bộ truyện tranh thiếu nhi nhiều tập của Việt Nam, tập truyện đầu tiên mang tên Sao sáng xứ Thanh được Nhà xuất bản Đồng Nai phát hành giữa tháng 6 năm 2003.\r\nBan đầu, tác phẩm được đặt là Trạng Quỳnh (từ tập 1 đến tập 24), còn từ tập 25 trở đi thì đặt tên là Trạng Quỷnh.\r\nTác phẩm được thực hiện bởi tác giả Kim Khánh. Bộ truyện được phát hành bởi Nhà xuất bản Đồng Nai. Trung bình một tháng thì hai tập truyện Trạng Quỳnh – Trạng Quỷnh (tranh đen trắng) được phát hành. Truyện lấy bối cảnh cả 2 Đàng thời Trịnh – Nguyễn phân tranh, nếu xét riêng theo bố cục bộ truyện, thì thời gian này ở Đàng Ngoài vào những năm Bảo Thái dưới thời Hoàng đế Lê Dụ Tông và Nhiếp chính Định Nam Vương Trịnh Căn, Đàng Trong dưới thời Đức Tộ Quốc Công Minh Vương Nguyễn Phúc Chu, những sự kiện xảy ra trong truyện không chính xác tuyệt đối với những gì xảy ra trên thực tế. Tác phẩm này ban đầu kể lại về cuộc đời của Trạng Quỳnh – một người có tính cách trào phúng dân gian Việt Nam.', 'uploadimg/s34.jpg', 24, 'available', 492, '2025-08-25 18:53:35', 5, 4.6),
(35, 'Trạng Quỷnh Tập 120: Người Đạo Đức', 22, 6, 'Trạng Quỳnh – Trạng Quỷnh là một bộ truyện tranh thiếu nhi nhiều tập của Việt Nam, tập truyện đầu tiên mang tên Sao sáng xứ Thanh được Nhà xuất bản Đồng Nai phát hành giữa tháng 6 năm 2003.\r\nBan đầu, tác phẩm được đặt là Trạng Quỳnh (từ tập 1 đến tập 24), còn từ tập 25 trở đi thì đặt tên là Trạng Quỷnh.\r\nTác phẩm được thực hiện bởi tác giả Kim Khánh. Bộ truyện được phát hành bởi Nhà xuất bản Đồng Nai. Trung bình một tháng thì hai tập truyện Trạng Quỳnh – Trạng Quỷnh (tranh đen trắng) được phát hành. Truyện lấy bối cảnh cả 2 Đàng thời Trịnh – Nguyễn phân tranh, nếu xét riêng theo bố cục bộ truyện, thì thời gian này ở Đàng Ngoài vào những năm Bảo Thái dưới thời Hoàng đế Lê Dụ Tông và Nhiếp chính Định Nam Vương Trịnh Căn, Đàng Trong dưới thời Đức Tộ Quốc Công Minh Vương Nguyễn Phúc Chu, những sự kiện xảy ra trong truyện không chính xác tuyệt đối với những gì xảy ra trên thực tế. Tác phẩm này ban đầu kể lại về cuộc đời của Trạng Quỳnh – một người có tính cách trào phúng dân gian Việt Nam.', 'uploadimg/s35.jpg', 54, 'available', 295, '2025-08-25 18:53:35', 0, 0),
(36, 'Trạng Quỷnh Tập 234: Cuộc Phiêu Lưu Của Thằng Bé Sơ Sinh', 22, 6, 'Trạng Quỳnh – Trạng Quỷnh là một bộ truyện tranh thiếu nhi nhiều tập của Việt Nam, tập truyện đầu tiên mang tên Sao sáng xứ Thanh được Nhà xuất bản Đồng Nai phát hành giữa tháng 6 năm 2003.\r\nBan đầu, tác phẩm được đặt là Trạng Quỳnh (từ tập 1 đến tập 24), còn từ tập 25 trở đi thì đặt tên là Trạng Quỷnh.\r\nTác phẩm được thực hiện bởi tác giả Kim Khánh. Bộ truyện được phát hành bởi Nhà xuất bản Đồng Nai. Trung bình một tháng thì hai tập truyện Trạng Quỳnh – Trạng Quỷnh (tranh đen trắng) được phát hành. Truyện lấy bối cảnh cả 2 Đàng thời Trịnh – Nguyễn phân tranh, nếu xét riêng theo bố cục bộ truyện, thì thời gian này ở Đàng Ngoài vào những năm Bảo Thái dưới thời Hoàng đế Lê Dụ Tông và Nhiếp chính Định Nam Vương Trịnh Căn, Đàng Trong dưới thời Đức Tộ Quốc Công Minh Vương Nguyễn Phúc Chu, những sự kiện xảy ra trong truyện không chính xác tuyệt đối với những gì xảy ra trên thực tế. Tác phẩm này ban đầu kể lại về cuộc đời của Trạng Quỳnh – một người có tính cách trào phúng dân gian Việt Nam.', 'uploadimg/s36.jpg', 31, 'available', 160, '2025-08-25 18:53:35', 1, 5),
(37, 'Trạng Quỷnh Tập 230: Quyển  Sách Thuốc', 22, 6, 'Trạng Quỳnh – Trạng Quỷnh là một bộ truyện tranh thiếu nhi nhiều tập của Việt Nam, tập truyện đầu tiên mang tên Sao sáng xứ Thanh được Nhà xuất bản Đồng Nai phát hành giữa tháng 6 năm 2003.\r\nBan đầu, tác phẩm được đặt là Trạng Quỳnh (từ tập 1 đến tập 24), còn từ tập 25 trở đi thì đặt tên là Trạng Quỷnh.\r\nTác phẩm được thực hiện bởi tác giả Kim Khánh. Bộ truyện được phát hành bởi Nhà xuất bản Đồng Nai. Trung bình một tháng thì hai tập truyện Trạng Quỳnh – Trạng Quỷnh (tranh đen trắng) được phát hành. Truyện lấy bối cảnh cả 2 Đàng thời Trịnh – Nguyễn phân tranh, nếu xét riêng theo bố cục bộ truyện, thì thời gian này ở Đàng Ngoài vào những năm Bảo Thái dưới thời Hoàng đế Lê Dụ Tông và Nhiếp chính Định Nam Vương Trịnh Căn, Đàng Trong dưới thời Đức Tộ Quốc Công Minh Vương Nguyễn Phúc Chu, những sự kiện xảy ra trong truyện không chính xác tuyệt đối với những gì xảy ra trên thực tế. Tác phẩm này ban đầu kể lại về cuộc đời của Trạng Quỳnh – một người có tính cách trào phúng dân gian Việt Nam.', 'uploadimg/s37.jpg', 11, 'available', 132, '2025-08-25 18:53:35', 0, 0),
(38, 'Trạng Quỳnh Tập 19: Người Bạn Đồng Hành', 22, 6, 'Trạng Quỳnh – Trạng Quỷnh là một bộ truyện tranh thiếu nhi nhiều tập của Việt Nam, tập truyện đầu tiên mang tên Sao sáng xứ Thanh được Nhà xuất bản Đồng Nai phát hành giữa tháng 6 năm 2003.\r\nBan đầu, tác phẩm được đặt là Trạng Quỳnh (từ tập 1 đến tập 24), còn từ tập 25 trở đi thì đặt tên là Trạng Quỷnh.\r\nTác phẩm được thực hiện bởi tác giả Kim Khánh. Bộ truyện được phát hành bởi Nhà xuất bản Đồng Nai. Trung bình một tháng thì hai tập truyện Trạng Quỳnh – Trạng Quỷnh (tranh đen trắng) được phát hành. Truyện lấy bối cảnh cả 2 Đàng thời Trịnh – Nguyễn phân tranh, nếu xét riêng theo bố cục bộ truyện, thì thời gian này ở Đàng Ngoài vào những năm Bảo Thái dưới thời Hoàng đế Lê Dụ Tông và Nhiếp chính Định Nam Vương Trịnh Căn, Đàng Trong dưới thời Đức Tộ Quốc Công Minh Vương Nguyễn Phúc Chu, những sự kiện xảy ra trong truyện không chính xác tuyệt đối với những gì xảy ra trên thực tế. Tác phẩm này ban đầu kể lại về cuộc đời của Trạng Quỳnh – một người có tính cách trào phúng dân gian Việt Nam.', 'uploadimg/s38.jpg', 8, 'available', 62, '2025-08-25 18:53:35', 0, 0),
(39, 'Trạng Quỷnh Tập 188: Nhặt Được Báu Vật', 22, 6, 'Trạng Quỳnh – Trạng Quỷnh là một bộ truyện tranh thiếu nhi nhiều tập của Việt Nam, tập truyện đầu tiên mang tên Sao sáng xứ Thanh được Nhà xuất bản Đồng Nai phát hành giữa tháng 6 năm 2003.\r\nBan đầu, tác phẩm được đặt là Trạng Quỳnh (từ tập 1 đến tập 24), còn từ tập 25 trở đi thì đặt tên là Trạng Quỷnh.\r\nTác phẩm được thực hiện bởi tác giả Kim Khánh. Bộ truyện được phát hành bởi Nhà xuất bản Đồng Nai. Trung bình một tháng thì hai tập truyện Trạng Quỳnh – Trạng Quỷnh (tranh đen trắng) được phát hành. Truyện lấy bối cảnh cả 2 Đàng thời Trịnh – Nguyễn phân tranh, nếu xét riêng theo bố cục bộ truyện, thì thời gian này ở Đàng Ngoài vào những năm Bảo Thái dưới thời Hoàng đế Lê Dụ Tông và Nhiếp chính Định Nam Vương Trịnh Căn, Đàng Trong dưới thời Đức Tộ Quốc Công Minh Vương Nguyễn Phúc Chu, những sự kiện xảy ra trong truyện không chính xác tuyệt đối với những gì xảy ra trên thực tế. Tác phẩm này ban đầu kể lại về cuộc đời của Trạng Quỳnh – một người có tính cách trào phúng dân gian Việt Nam.', 'uploadimg/s39.jpg', 17, 'available', 626, '2025-08-25 18:53:35', 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `book_categories`
--

CREATE TABLE `book_categories` (
  `category_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_categories`
--

INSERT INTO `book_categories` (`category_id`, `book_id`) VALUES
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 11),
(1, 12),
(1, 13),
(1, 14),
(1, 15),
(1, 16),
(1, 17),
(2, 1),
(2, 28),
(2, 31),
(2, 32),
(3, 17),
(3, 18),
(3, 29),
(3, 30),
(4, 8),
(4, 9),
(4, 28),
(4, 31),
(4, 32),
(5, 1),
(5, 3),
(5, 5),
(5, 8),
(5, 32),
(6, 27),
(6, 33),
(6, 34),
(6, 35),
(6, 37),
(6, 38),
(6, 39),
(7, 6),
(7, 7),
(7, 19),
(7, 20),
(7, 21),
(7, 22),
(7, 23),
(7, 24),
(7, 25),
(7, 26);

-- --------------------------------------------------------

--
-- Table structure for table `book_tags`
--

CREATE TABLE `book_tags` (
  `book_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `book_tags`
--

INSERT INTO `book_tags` (`book_id`, `tag_id`) VALUES
(1, 3),
(1, 6),
(1, 7),
(2, 2),
(2, 15),
(3, 2),
(3, 15),
(4, 2),
(4, 15),
(4, 16),
(5, 2),
(5, 6),
(5, 15),
(5, 16),
(6, 5),
(6, 6),
(6, 7),
(7, 5),
(7, 6),
(8, 3),
(8, 6),
(8, 13),
(9, 5),
(9, 6),
(11, 1),
(11, 6),
(11, 13),
(12, 1),
(12, 2),
(12, 15),
(12, 16),
(13, 1),
(13, 2),
(13, 15),
(13, 16),
(14, 2),
(14, 15),
(14, 16),
(15, 2),
(15, 15),
(15, 16),
(16, 1),
(16, 2),
(16, 15),
(16, 16),
(17, 6),
(17, 12),
(17, 15),
(18, 12),
(18, 16),
(19, 5),
(19, 6),
(19, 16),
(20, 5),
(20, 6),
(20, 16),
(21, 5),
(21, 6),
(21, 16),
(22, 5),
(22, 6),
(22, 16),
(23, 5),
(23, 6),
(23, 16),
(24, 6),
(24, 7),
(24, 10),
(25, 7),
(25, 9),
(26, 6),
(26, 7),
(27, 3),
(27, 5),
(28, 3),
(28, 6),
(28, 16),
(29, 12),
(29, 16),
(30, 11),
(30, 12),
(30, 13),
(31, 3),
(31, 8),
(32, 3),
(32, 6),
(33, 5),
(33, 6),
(34, 5),
(34, 6),
(35, 5),
(35, 6),
(36, 5),
(37, 5),
(37, 6),
(38, 5),
(38, 6),
(39, 5),
(39, 6);

-- --------------------------------------------------------

--
-- Table structure for table `borrow_transactions`
--

CREATE TABLE `borrow_transactions` (
  `transaction_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `request_date` datetime DEFAULT current_timestamp(),
  `approve_date` datetime DEFAULT NULL,
  `due_date` datetime DEFAULT NULL,
  `return_date` datetime DEFAULT NULL,
  `status` enum('pending','approved','rejected','borrowed','returned','overdue') DEFAULT 'pending',
  `renewal_count` int(11) DEFAULT 0,
  `renewal_request` tinyint(1) DEFAULT 0,
  `renewal_status` enum('pending','approved','rejected') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_transactions`
--

INSERT INTO `borrow_transactions` (`transaction_id`, `user_id`, `book_id`, `request_date`, `approve_date`, `due_date`, `return_date`, `status`, `renewal_count`, `renewal_request`, `renewal_status`) VALUES
(1, 17, 27, '2025-09-05 23:30:15', '2025-09-17 15:03:53', '2025-10-01 15:03:53', '2025-09-17 15:09:17', 'returned', 0, 0, NULL),
(2, 17, 6, '2025-09-08 01:48:20', '2025-09-20 05:02:50', '2025-10-06 01:48:38', NULL, 'rejected', 0, 1, 'pending'),
(3, 17, 12, '2025-09-08 01:52:59', '2025-09-08 01:59:12', '2025-09-22 01:59:12', '2025-09-20 03:09:46', 'returned', 0, 0, NULL),
(4, 17, 13, '2025-09-08 01:53:08', '2025-09-08 01:59:17', '2025-09-22 01:59:17', NULL, 'approved', 0, 0, NULL),
(28, 12, 34, '2025-09-08 18:12:44', '2025-09-08 18:14:28', '2025-09-22 18:14:28', NULL, 'approved', 0, 0, NULL),
(29, 12, 34, '2025-09-08 18:13:37', '2025-09-08 18:14:31', '2025-09-22 18:14:31', NULL, 'approved', 0, 0, NULL),
(30, 12, 5, '2025-09-08 18:13:47', '2025-09-08 18:14:33', '2025-09-22 18:14:33', NULL, 'approved', 0, 0, NULL),
(31, 12, 27, '2025-09-08 18:13:54', '2025-09-08 18:14:35', '2025-09-22 18:14:35', NULL, 'approved', 0, 0, NULL),
(32, 12, 2, '2025-09-08 18:13:59', '2025-09-08 18:14:37', '2025-09-22 18:14:37', NULL, 'approved', 0, 0, NULL),
(33, 12, 24, '2025-09-08 18:14:05', '2025-09-08 18:14:39', NULL, NULL, 'rejected', 0, 0, NULL),
(34, 12, 26, '2025-09-08 18:14:12', '2025-09-08 18:14:43', NULL, NULL, 'rejected', 0, 0, NULL),
(35, 12, 39, '2025-09-08 18:14:19', '2025-09-08 18:14:45', NULL, NULL, 'rejected', 0, 0, NULL),
(36, 17, 11, '2025-09-17 15:33:10', '2025-09-17 15:33:22', '2025-10-29 15:33:22', NULL, 'approved', 0, 0, 'approved'),
(37, 17, 16, '2025-09-18 13:12:38', '2025-09-18 13:12:49', '2025-10-09 13:12:49', NULL, 'approved', 0, 0, 'approved'),
(38, 17, 2, '2025-09-20 12:00:11', NULL, NULL, NULL, 'pending', 0, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `category_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `name`, `description`, `created_at`, `category_image`) VALUES
(1, 'Công Nghệ Thông Tin', 'Công nghệ thông tin (CNTT), hay Information Technology (IT), là ngành sử dụng hệ thống máy tính, phần mềm và mạng để xử lý, lưu trữ, bảo vệ và truyền tải thông tin. Ngành này có vai trò quan trọng trong nền kinh tế số, bao gồm các chuyên ngành phổ biến như kỹ thuật phần mềm, an toàn thông tin, khoa học dữ liệu, và hệ thống thông tin. CNTT đóng góp vào mọi lĩnh vực của đời sống, từ kinh tế, giáo dục đến y tế, và là lĩnh vực có tốc độ phát triển nhanh chóng với nhiều cơ hội nghề nghiệp hấp dẫn. ', '2025-08-18 20:59:19', 'catagimg/cntt.jpg'),
(2, 'Tâm Lý Học', 'Tâm lý học là ngành khoa học nghiên cứu về tâm trí và hành vi con người, tìm hiểu cách chúng ta suy nghĩ, cảm nhận và hành động, cũng như cách chúng ta tương tác với môi trường xung quanh. Ngành này bao gồm nhiều lĩnh vực chuyên sâu như tâm lý học lâm sàng, giáo dục, xã hội, tổ chức, và ứng dụng kiến thức để cải thiện sức khỏe tinh thần và cuộc sống', '2025-08-18 21:00:08', 'catagimg/tlh.jpg'),
(3, 'Luật', 'Pháp luật là một tập hợp các quy tắc được tạo ra và có thể thi hành bởi các cơ sở xã hội hoặc chính phủ để điều chỉnh hành vi, với định nghĩa chính xác của nó là vấn đề tranh cãi kéo dài. Điều này đã được mô tả theo nhiều cách khác nhau, như một khoa học và là nghệ thuật công lý.', '2025-08-18 21:16:53', 'catagimg/law.jpg'),
(4, 'Sách Kỹ Năng Sống', 'Kỹ năng sống là tập hợp các hành vi tích cực và khả năng thích nghi cho phép mỗi cá nhân đối phó hiệu quả với các nhu cầu và thách thức của cuộc sống hàng ngày; nói cách khác là khả năng tâm lý xã hội.', '2025-08-18 21:20:08', 'catagimg/skill.jpg'),
(5, 'Văn Học Nước Ngoài', 'Văn học nước ngoài là một lĩnh vực rộng lớn bao gồm các tác phẩm văn học được sáng tác ở các quốc gia khác ngoài Việt Nam. Nó bao gồm nhiều thể loại như tiểu thuyết, truyện ngắn, thơ, kịch, và các thể loại khác. Việc nghiên cứu và tiếp xúc với văn học nước ngoài giúp mở rộng kiến thức, hiểu biết về các nền văn hóa khác nhau, và phát triển tư duy sáng tạo.', '2025-08-18 21:20:38', 'catagimg/foreign.jpg'),
(6, 'Truyện tranh/Tiểu Thuyết', 'Truyện tranh là một phương tiện kể chuyện bằng hình ảnh kết hợp văn bản, miêu tả câu chuyện hoặc ý tưởng thông qua các hình vẽ nối tiếp nhau và lời thoại, giúp truyền tải nội dung một cách sinh động đến độc giả ở mọi lứa tuổi. ', '2025-08-18 21:21:35', 'catagimg/comic.jpg'),
(7, 'Văn Học Việt Nam', 'Văn học Việt Nam là toàn bộ các sáng tác ngữ văn của người Việt, bao gồm cả văn học dân gian truyền miệng và văn học viết, phản ánh đời sống, tâm tư, tư tưởng của dân tộc Việt Nam qua các thời kỳ lịch sử. Nền văn học này mang tính nghệ thuật, sử dụng ngôn từ để tạo nên hình tượng và thể hiện thế giới nội tâm, với quá trình phát triển gắn liền với lịch sử, văn hóa và xã hội của đất nước. ', '2025-08-22 20:08:53', 'catagimg/VN.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `com_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `rating` tinyint(4) DEFAULT NULL CHECK (`rating` between 1 and 5),
  `cmt` text NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`com_id`, `book_id`, `user_id`, `name`, `rating`, `cmt`, `create_at`) VALUES
(3, 9, 17, 'Q', 5, 'sfesgsr', '2025-09-05 11:24:25'),
(4, 9, 17, 'Ari Haris', 5, 'Hay quá, đúng thực tế, trúng thực dụng :>>>', '2025-09-05 12:25:19'),
(5, 34, 17, 'Azu-chan', 5, 'hài quá chừng luôn', '2025-09-05 12:27:22'),
(6, 34, 17, 'Linna', 4, 'hmmm, hơi khó hiểu cái hài ở đâu á', '2025-09-05 12:27:46'),
(7, 34, 17, 'Q', 5, 'Hay quá !!!!', '2025-09-05 12:37:12'),
(8, 36, 12, 'A', 5, 'Hay', '2025-09-05 12:39:41'),
(9, 34, 17, 'Azu-chan', 5, 'Tuyệt ghê', '2025-09-05 12:47:01'),
(10, 34, 17, 'Kin', 4, 'Cũng được đó', '2025-09-05 12:49:22'),
(11, 6, 17, 'Mina-chan', 5, 'Hay quá, xuất xắc luônn óooo', '2025-09-05 14:37:38'),
(12, 6, 17, 'Tui thích lắm đó nha', 5, 'Tuyệt vời quá bà thơ !!!!', '2025-09-05 14:38:08'),
(13, 6, 17, 'Hihihiihi', 5, 'Đỉnh nók kịch trần', '2025-09-05 14:38:29'),
(14, 6, 17, 'Hehehehe', 5, 'QUá đã luôn hú hú', '2025-09-05 14:38:43'),
(15, 6, 17, 'Q', 5, 'Hy hy tuyệt vời lắm luôn á', '2025-09-05 14:44:43'),
(16, 11, 17, 'Azu-chan', 5, 'HMmmmm', '2025-09-07 18:26:11'),
(17, 11, 17, 'Ari Haris', 5, 'Có vẻ rất thú vị á', '2025-09-07 18:26:30'),
(18, 3, 12, 'A', 5, 'Hay !!!!', '2025-09-08 10:48:15'),
(19, 32, 17, 'Ari Haris', 5, 'Vẫn ổn thôi :))))', '2025-09-08 16:56:56'),
(20, 32, 17, 'Q', 5, 'Hay quá !!!', '2025-09-17 06:32:49'),
(21, 32, 17, 'Linna', 5, 'Tuyệt vời', '2025-09-17 06:33:00'),
(22, 32, 17, 'Lana', 5, 'Không hiểu lắm nhỉ', '2025-09-17 06:33:13'),
(23, 32, 17, 'PPP', 5, '11111111111', '2025-09-17 06:33:21'),
(24, 9, 17, 'W', 5, 'Xuất sắc luôn nha :>>>', '2025-09-17 06:33:51'),
(25, 9, 17, 'OMG', 5, 'Mễ Mông đỉnh quá', '2025-09-17 06:34:05'),
(26, 9, 17, 'PP', 5, 'Mình thích Mễ Mông cực', '2025-09-17 06:34:17'),
(27, 9, 17, 'Azu', 5, 'Hay thế nhỉ', '2025-09-17 06:34:39'),
(28, 27, 17, 'M', 5, 'Cũng cũng đi', '2025-09-17 06:34:56'),
(29, 27, 17, 'NKP', 4, 'Ôi truyện teen', '2025-09-17 06:35:11'),
(30, 27, 17, 'lima-chan', 4, 'Như là yêu :V', '2025-09-17 06:35:33'),
(31, 27, 17, 'ppppp', 4, 'Không thích lắm', '2025-09-17 06:35:41'),
(32, 1, 17, '???', 3, 'Gì khó hiểu quá', '2025-09-17 06:47:10'),
(33, 1, 17, 'Ari', 5, 'Khó hiểu vãi nhưng mà đọc cũng cuốn', '2025-09-17 06:47:32');

-- --------------------------------------------------------

--
-- Table structure for table `favorites`
--

CREATE TABLE `favorites` (
  `favorite_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `book_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `favorites`
--

INSERT INTO `favorites` (`favorite_id`, `user_id`, `book_id`, `created_at`) VALUES
(18, 17, 27, '2025-09-05 16:31:06'),
(21, 17, 11, '2025-09-07 18:27:03'),
(22, 17, 6, '2025-09-07 18:48:19'),
(24, 12, 3, '2025-09-08 10:47:35'),
(27, 12, 8, '2025-09-08 16:13:17'),
(28, 12, 9, '2025-09-08 16:13:24'),
(29, 12, 34, '2025-09-08 16:13:29'),
(30, 12, 4, '2025-09-08 16:13:36'),
(31, 12, 1, '2025-09-08 16:13:43'),
(32, 12, 20, '2025-09-08 16:13:50'),
(33, 17, 16, '2025-09-18 06:12:40'),
(34, 17, 2, '2025-09-20 04:57:50');

-- --------------------------------------------------------

--
-- Table structure for table `news`
--

CREATE TABLE `news` (
  `news_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `news`
--

INSERT INTO `news` (`news_id`, `title`, `content`, `created_at`) VALUES
(1, 'Mùa Xuân Hoa Nở, LimeLeaf Có Sách Mới', '<p>Mùa xuân luôn là khoảng thời gian tươi đẹp để bắt đầu những hành trình mới. LimeLeaf hân hạnh giới thiệu bộ sưu tập sách mới đa dạng cho mọi độc giả, từ người yêu văn học cho đến những ai đang tìm kiếm tri thức và kỹ năng thực tế.</p>\r\n\r\n  <h2>1. Văn học nước ngoài – Thổi làn gió mới vào kệ sách</h2>\r\n  <ul>\r\n    <li><strong>Tiểu thuyết đương đại:</strong> Những tác phẩm đoạt giải thưởng quốc tế, được dịch mới nhất, mang đến góc nhìn phong phú về văn hóa và con người khắp thế giới.</li>\r\n    <li><strong>Kinh điển bất hủ:</strong> Các bản dịch mới với lời giới thiệu và chú thích cập nhật, giúp bạn đọc tiếp cận tinh hoa văn chương toàn cầu một cách trọn vẹn.</li>\r\n  </ul>\r\n\r\n  <h2>2. Sách kỹ năng sống – Hành trang cho năm mới</h2>\r\n  <ul>\r\n    <li><strong>Quản lý thời gian & thói quen:</strong> Hướng dẫn xây dựng lối sống hiệu quả, cân bằng giữa công việc và cuộc sống.</li>\r\n    <li><strong>Giao tiếp & phát triển sự nghiệp:</strong> Từ nghệ thuật thuyết phục đến bí quyết làm việc nhóm, những đầu sách này giúp bạn nâng cao kỹ năng cần thiết trong môi trường hiện đại.</li>\r\n  </ul>\r\n\r\n  <h2>3. Tâm lý học – Hiểu bản thân, thấu cảm người khác</h2>\r\n  <ul>\r\n    <li><strong>Tâm lý tích cực:</strong> Các nghiên cứu và phương pháp thực tiễn để tăng cường sức khỏe tinh thần, tìm thấy niềm vui mỗi ngày.</li>\r\n    <li><strong>Tâm lý ứng dụng:</strong> Giúp bạn hiểu động cơ, hành vi của con người, từ đó cải thiện mối quan hệ và ra quyết định sáng suốt.</li>\r\n  </ul>\r\n\r\n  <h2>Ưu đãi &amp; Tiện ích dành cho bạn đọc mượn sách</h2>\r\n  <ul>\r\n    <li><strong>Gia hạn miễn phí lần đầu:</strong> Mỗi cuốn sách mới trong bộ sưu tập mùa xuân được miễn phí gia hạn thêm 7 ngày cho lần mượn đầu tiên.</li>\r\n    <li><strong>Đặt giữ trước không tốn phí:</strong> Bạn đọc có thể đặt trước các đầu sách hot mà không mất phí giữ chỗ. Hệ thống sẽ tự động thông báo qua email/SMS khi sách sẵn sàng.</li>\r\n    <li><strong>Điểm thưởng thành viên:</strong> Mỗi lần mượn hoặc trả sách đúng hạn, bạn nhận điểm thưởng. Tích lũy điểm để đổi lấy quà tặng nhỏ (bookmark, túi vải LimeLeaf, phiếu gia hạn thêm ngày).</li>\r\n    <li><strong>Top độc giả tháng:</strong> 10 độc giả mượn nhiều và trả đúng hạn nhất sẽ được vinh danh trên website và nhận huy hiệu “Bạn đọc Vàng”.</li>\r\n  </ul>', '2025-09-17 14:18:16'),
(2, 'Sách mới cập nhật tháng 9 tại LimeLeaf', '📚 Văn học nước ngoài\n\n“Ngôi Nhà Ngàn Cánh Hạc” – Yasunari Kawabata\nTiểu thuyết tinh tế, giàu hình ảnh về tình yêu, nghệ thuật trà đạo và những khát vọng sâu kín của con người.\n\n“Đại Dương Cuối Con Đường” – Neil Gaiman\nPha trộn giữa kỳ ảo và hiện thực, dẫn dắt người đọc trở về tuổi thơ đầy bí ẩn.\n\n“Những Người Khốn Khổ” – Victor Hugo (ấn bản bìa cứng mới)\nBản dịch chỉnh sửa mới, chú thích đầy đủ, dành cho độc giả sưu tầm.\n\n🌱 Sách kỹ năng sống\n\n“Atomic Habits – Thói Quen Tí Hon Hiệu Quả Bất Ngờ” – James Clear\nHướng dẫn tạo dựng thói quen tốt và phá bỏ thói quen xấu.\n\n“Deep Work – Làm Việc Sâu” – Cal Newport\nBí quyết tập trung cao độ để đạt hiệu suất vượt trội.\n\n“Nghệ Thuật Tinh Gọn – Essentialism” – Greg McKeown\nGiúp bạn tập trung vào điều thật sự quan trọng, cắt bỏ việc thừa.\n\n🧠 Tâm lý học\n\n“Tâm Lý Học Về Tiền” – Morgan Housel\nGiải mã cách cảm xúc chi phối các quyết định tài chính.\n\n“Tư Duy Nhanh và Chậm” – Daniel Kahneman\nKinh điển về hai hệ thống tư duy và cách chúng ảnh hưởng lựa chọn của chúng ta.\n\n“The Body Keeps the Score – Cơ Thể Ghi Nhớ” – Bessel van der Kolk\nTìm hiểu tác động của chấn thương tâm lý lên cơ thể và tâm trí.', '2025-09-17 14:21:02'),
(3, 'Cẩm nang đọc sách tháng 8', '📖 Cẩm Nang Đọc Sách Tháng 8\n\nTháng 8 – khoảnh khắc giao mùa từ rực rỡ hè sang se lạnh thu – là thời điểm lý tưởng để chậm lại và đắm mình trong những trang sách. LimeLeaf gợi ý bộ sưu tập giúp bạn tìm cảm hứng, trau dồi kỹ năng và làm mới tâm hồn.\n\n🌍 Văn học nước ngoài\n- “Nhà Giả Kim” – Paulo Coelho\nHành trình tìm kiếm ước mơ và ý nghĩa cuộc sống.\n- “Tiệm Sách Cũ Paris” – Jeremy Mercer\nCâu chuyện có thật về một “thiên đường” sách giữa lòng Paris.\n- “Kafka Bên Bờ Biển” – Haruki Murakami\nMột thế giới siêu thực, thôi thúc suy ngẫm về định mệnh và tự do.\n\n💡 Sách kỹ năng & phát triển bản thân\n- “7 Thói Quen Hiệu Quả” – Stephen R. Covey\nCẩm nang kinh điển giúp định hình lối sống chủ động.\n- “Ikigai – Đi Tìm Lý Do Tồn Tại” – Héctor García & Francesc Miralles\nKhám phá bí quyết sống lâu, sống vui của người Nhật.\n- “Làm Chủ Tư Duy, Thay Đổi Vận Mệnh” – Adam Khoo\nTruyền cảm hứng bứt phá trong công việc và cuộc sống.\n\n🧠 Tâm lý – Nuôi dưỡng cảm xúc\n- “Nghệ Thuật Tinh Tế Của Việc Không Quan Tâm” – Mark Manson\nHọc cách tập trung vào điều thật sự quan trọng.\n- “Trí Tuệ Cảm Xúc” – Daniel Goleman\nHiểu rõ sức mạnh của EQ và ảnh hưởng đến các mối quan hệ.\n\n✨ Tips Đọc Sách Tháng 8\n1. Đọc ngoài trời: Mang sách ra ban công hay công viên.\n2. Đặt mục tiêu nhỏ: 20–30 phút mỗi ngày.\n3. Ghi chú cảm nhận: Lưu lại suy nghĩ, trích dẫn yêu thích.', '2025-09-17 14:22:21');

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `profile_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `gender` enum('M','F','O') DEFAULT 'O',
  `avatar` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`profile_id`, `user_id`, `fullname`, `birthday`, `gender`, `avatar`, `created_at`, `updated_at`) VALUES
(1, 17, 'Haris Ari', '2000-05-15', 'F', 'avatar_user/ariharis.jpg', '2025-09-07 17:21:08', '2025-09-07 17:22:13'),
(5, 12, 'A', '2001-08-14', 'M', 'avatar_user/A.jpg', '2025-09-08 10:06:56', '2025-09-08 10:36:01');

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `tag_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`tag_id`, `name`) VALUES
(1, 'Kỹ thuật '),
(2, 'Máy tính '),
(3, 'Tâm lý '),
(4, 'Trinh Thám '),
(5, 'Tình Cảm'),
(6, 'Đời sống '),
(7, 'Hồi ký - Tùy Bút'),
(8, 'Ngoại Ngữ'),
(9, 'Huyền Bí - Giả Tưởng'),
(10, 'Lịch Sử'),
(11, 'Chính trị'),
(12, 'Luật Pháp'),
(13, 'Marketing'),
(14, 'Thể thao'),
(15, 'Tài Liệu Học Tập'),
(16, 'Giáo dục');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` tinyint(4) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `email`, `phone`, `role`) VALUES
(1, 'LimeAdmin', '$2y$10$9SUQawXXinNXK.a7U.mTEOY6f3ph0wWbm843cbNeDKZSV0KfK9NYi', '2251120238@ut.edu.vn', '0943515447', 1),
(2, 'Lime', 'LimeUser062004', 'LimeU@gmail.com', NULL, 0),
(3, 'Libchan', '102004', 'Libchan@gmail.com', NULL, 0),
(12, 'a', '$2y$10$gANB.XpywVsfkPT/TVC.w.ioQ2yD/wcAYd1II8qoLy.C8Kvghhm1S', 'a', '023578600', 0),
(13, 'Has', '$2y$10$gDeM1K.7Xbv4Jk8cjYLIFelHNIm1zL0/H5DZV2mlc3lR90zth.mxa', 'ariharis@gmail.com', '0698234236', 0),
(17, 'ariharis', '$2y$10$i787KkgqUiqer5e.07/sIOxqtgt6kyHcrNM312bCji11OG0naCCyi', 'arita@gmail.com', '02371548620', 0),
(18, 'MQ', '$2y$10$tLddHDKnIparU5aRr58q/uGCaYPMxIPH/.TdmQbQCqjZCkvhDNkly', 'mq@gmail.com', '0235748963', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `authors`
--
ALTER TABLE `authors`
  ADD PRIMARY KEY (`author_id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`book_id`),
  ADD KEY `author_id` (`author_id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `book_categories`
--
ALTER TABLE `book_categories`
  ADD PRIMARY KEY (`category_id`,`book_id`),
  ADD KEY `fk_book` (`book_id`);

--
-- Indexes for table `book_tags`
--
ALTER TABLE `book_tags`
  ADD PRIMARY KEY (`book_id`,`tag_id`),
  ADD KEY `tag_id` (`tag_id`);

--
-- Indexes for table `borrow_transactions`
--
ALTER TABLE `borrow_transactions`
  ADD PRIMARY KEY (`transaction_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`com_id`),
  ADD KEY `book_id` (`book_id`),
  ADD KEY `fk_comments_users` (`user_id`);

--
-- Indexes for table `favorites`
--
ALTER TABLE `favorites`
  ADD PRIMARY KEY (`favorite_id`),
  ADD UNIQUE KEY `user_id` (`user_id`,`book_id`),
  ADD KEY `book_id` (`book_id`);

--
-- Indexes for table `news`
--
ALTER TABLE `news`
  ADD PRIMARY KEY (`news_id`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`profile_id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`tag_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `authors`
--
ALTER TABLE `authors`
  MODIFY `author_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `book_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=54;

--
-- AUTO_INCREMENT for table `borrow_transactions`
--
ALTER TABLE `borrow_transactions`
  MODIFY `transaction_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `com_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `favorites`
--
ALTER TABLE `favorites`
  MODIFY `favorite_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `news`
--
ALTER TABLE `news`
  MODIFY `news_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `profile_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `tag_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`author_id`) REFERENCES `authors` (`author_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `books_ibfk_2` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `book_categories`
--
ALTER TABLE `book_categories`
  ADD CONSTRAINT `fk_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`) ON DELETE CASCADE;

--
-- Constraints for table `book_tags`
--
ALTER TABLE `book_tags`
  ADD CONSTRAINT `book_tags_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `book_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`tag_id`) ON DELETE CASCADE;

--
-- Constraints for table `borrow_transactions`
--
ALTER TABLE `borrow_transactions`
  ADD CONSTRAINT `borrow_transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `borrow_transactions_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comments_users` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `favorites`
--
ALTER TABLE `favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`),
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`book_id`) REFERENCES `books` (`book_id`);

--
-- Constraints for table `profiles`
--
ALTER TABLE `profiles`
  ADD CONSTRAINT `profiles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
