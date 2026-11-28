โปรเจกต์ final_68704662
เทคโนโลยี: Vue.js 3 (CDN), Bootstrap 5, PHP PDO, MySQL

วิธีติดตั้งบน XAMPP
1. แตก ZIP แล้วนำโฟลเดอร์ final_68704662 ไปไว้ที่ C:\xampp\htdocs\
2. เปิด XAMPP แล้ว Start Apache และ MySQL
3. เข้า http://localhost/phpmyadmin
4. สร้างฐานข้อมูลชื่อ final_db (collation utf8mb4_general_ci)
5. เลือก Import แล้วนำเข้าไฟล์ final_db.sql ที่อยู่ในโฟลเดอร์นี้
6. ตรวจสอบการเชื่อมต่อใน api/db.php (ค่าเริ่มต้น root และ password ว่าง)
7. เปิด http://localhost/final_68704662/

บัญชีทดสอบจากฐานข้อมูลที่ให้มา
- admin / 1234
- user / 1234
- manee / 4321
- mali / 4321

โครงสร้าง
index.html       หน้า Home, Login และจัดการพนักงาน
assets/app.js    Vue 3
assets/style.css รูปแบบหน้าเว็บ
api/db.php       PDO connection และ helper
api/auth.php     Login / Logout / ตรวจ session
api/products.php API แสดงสินค้า
api/employees.php API CRUD พนักงาน
uploads/         เก็บรูปภาพที่อัปโหลด

หมายเหตุสำคัญ
- ไฟล์ SQL ต้นฉบับมี employees และ products ตามข้อสอบ ใช้ข้อมูลเดิมโดยไม่แก้ schema
- ตาราง employees ไม่มี email และตำแหน่ง จึงแสดงที่อยู่และเบอร์โทรศัพท์ตามฟิลด์ที่มีจริง
- เพิ่มพนักงานใหม่ ระบบสร้าง username อัตโนมัติและกำหนดรหัสผ่านเริ่มต้น 1234
- รูปสินค้าจะแสดงได้เมื่อคัดลอกรูปจริงมาไว้ใน uploads/ โดยใช้ชื่อไฟล์ตามคอลัมน์ image หากไม่มีจะแสดงภาพสำรอง
- ต้องเชื่อมต่ออินเทอร์เน็ตเพื่อโหลด Vue และ Bootstrap CDN
- รหัสผ่านใน SQL ตัวอย่างเป็น plain text ตามไฟล์ที่ได้รับ ควรเปลี่ยนเป็น password_hash/password_verify หากนำไปใช้จริง

รูปภาพที่เตรียมไว้ในโฟลเดอร์ uploads
- product_shirt.webp : รูปเสื้อ เชื่อมกับสินค้ารายการแรกในฐานข้อมูลแล้ว
- sample_portrait.jpg : รูปตัวอย่างบุคคล สำหรับเลือกอัปโหลดในฟอร์มพนักงาน
- sample_avatar.png : รูปอวตารตัวอย่าง สำหรับเลือกอัปโหลดในฟอร์มพนักงาน
- sample_dog.jpg : รูปสุนัขตัวอย่าง (ไฟล์รูปที่แนบมา) สามารถนำไปทดลองแสดงรูปได้

วิธีเพิ่มรูปพนักงาน
1. เข้าเมนูจัดการพนักงาน แล้วกดเพิ่มหรือแก้ไข
2. กดเลือกไฟล์รูปภาพ แล้วเลือกไฟล์จาก uploads หรือโฟลเดอร์ในเครื่อง
3. กดบันทึก ระบบจะคัดลอกรูปไปเก็บใน uploads ให้อัตโนมัติ

หมายเหตุ: รูปที่แนบมาซ้ำกันจะเก็บไว้เพียงไฟล์เดียว เพื่อลดขนาด ZIP
