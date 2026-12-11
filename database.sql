SET NAMES utf8mb4;
CREATE TABLE categories(id INT AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(10) NOT NULL, name VARCHAR(50) NOT NULL, about VARCHAR(200) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE books(id INT AUTO_INCREMENT PRIMARY KEY, category_id INT NOT NULL, title VARCHAR(150) NOT NULL, author VARCHAR(100) NOT NULL, description VARCHAR(255) NOT NULL, image VARCHAR(50) NOT NULL, FOREIGN KEY(category_id) REFERENCES categories(id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE borrowings(id INT AUTO_INCREMENT PRIMARY KEY, student_name VARCHAR(100) NOT NULL, student_no VARCHAR(12) NOT NULL, book_id INT NOT NULL, borrow_date DATE NOT NULL, return_date DATE NOT NULL, FOREIGN KEY(book_id) REFERENCES books(id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
CREATE TABLE messages(id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL, message TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO categories(slug,name,about) VALUES
('lit','أدب','روايات وسير تحكي الإنسان ومجتمعه.'),
('sci','علوم','كتب تشرح الكون والحياة.'),
('hist','تاريخ','كيف وصلت المجتمعات إلى ما هي عليه.'),
('tech','تكنولوجيا','البرمجة وكيف يعمل الحاسوب.');
INSERT INTO books(category_id,title,author,description,image) VALUES
(1,'الأيام','طه حسين','سيرة ذاتية عن الطفولة وطلب العلم.','b1.svg'),
(1,'رجال في الشمس','غسان كنفاني','رواية عن ثلاثة فلسطينيين يبحثون عن حياة أفضل.','b2.svg'),
(2,'تاريخ موجز للزمن','ستيفن هوكينغ','مدخل مبسط إلى الكون والثقوب السوداء.','b3.svg'),
(2,'أصل الأنواع','تشارلز داروين','العمل المؤسس لنظرية الانتخاب الطبيعي.','b4.svg'),
(3,'مقدمة ابن خلدون','ابن خلدون','دراسة في العمران وأحوال الدول.','b5.svg'),
(3,'العاقل','يوفال نوح هراري','موجز لتاريخ الجنس البشري.','b6.svg'),
(4,'Clean Code','Robert C. Martin','مبادئ كتابة شيفرة واضحة.','b7.svg'),
(4,'Code','Charles Petzold','كيف تعمل الحواسيب من الأساس.','b8.svg');
