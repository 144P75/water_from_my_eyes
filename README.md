# StockDrinks
 
ระบบจัดการสต็อกและการขายของร้านขายส่งเครื่องดื่ม (ร้านน้ำ) พัฒนาด้วย Laravel, MySQL และ Tailwind CSS รันด้วย Docker
 
โปรเจกต์ทีม 5 คน ในรายวิชา CP352003 Database Management System and Database Design (ภาคเรียนที่ 2 ปีการศึกษา 2568) สาขาวิทยาการคอมพิวเตอร์ วิทยาลัยการคอมพิวเตอร์ มหาวิทยาลัยขอนแก่น

 
## ฟีเจอร์
 
ระบบรองรับผู้ใช้ 2 บทบาท คือ ผู้ดูแลระบบ (Admin) และพนักงานขาย (Salesman)
 
- **Login:** เข้าสู่ระบบด้วย Username และ Password
- **Dashboard:** ยอดขายประจำวัน จำนวนคำสั่งซื้อ จำนวนลูกค้าใหม่ กราฟรายได้ สินค้าขายดี สต็อกแยกตามหมวดหมู่ และแจ้งเตือนสินค้าใกล้หมด
- **Inventory:** ค้นหาและกรองสินค้าตามหมวดหมู่และสถานะสต็อก เพิ่มสินค้าใหม่
- **Sales:** เลือกสินค้า ระบุจำนวน เลือกลูกค้า บันทึกรายการขาย และพิมพ์ใบเสร็จ
- **Customer:** เพิ่ม แก้ไข ดูรายละเอียดลูกค้า และดูประวัติการซื้อของลูกค้าแต่ละราย
- **History:** ดูและค้นหาประวัติการขาย รายละเอียดแต่ละคำสั่งซื้อ
- **Stock In:** รับสินค้าเข้าจากซัพพลายเออร์ ดูรายละเอียด แก้ไข และลบใบรับสินค้า พร้อมข้อมูลซัพพลายเออร์
- **User:** ผู้ดูแลระบบเพิ่มและแก้ไขข้อมูลพนักงาน
 
## Tech Stack
 
| ส่วน | เทคโนโลยี |
| --- | --- |
| Backend | PHP, Laravel |
| Database | MySQL |
| Frontend | Blade, Tailwind CSS |
| Infra | Docker |
| Deploy | Railway |
 
## ฐานข้อมูล
 
ออกแบบฐานข้อมูล MySQL จำนวน 11 ตาราง ได้แก่ user, supplier, customer, order, order_detail, product, category, stock, purchase_order, purchase_detail และ payments
 
## วิธีรันโปรเจกต์
 
ต้องติดตั้ง [Docker](https://www.docker.com/) และ Git ก่อน
 
```bash
# 1. โคลนโปรเจกต์
git clone https://github.com/144P75/stockdrinks.git
cd stockdrinks
 
# 2. สร้างไฟล์ .env
cp .env.example .env
```
 
แก้ค่าฐานข้อมูลใน `.env` ให้ตรงกับ `docker-compose.yml` (ค่าเริ่มต้นใน `.env.example` ชี้ไปที่ฐานข้อมูลบน Railway)
 
```env
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=laravel
DB_PASSWORD=secret
```
 
จากนั้นรันด้วย Docker และตั้งค่าแอป
 
```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```
 
เปิดที่ http://localhost:8000 ล็อกอินด้วยบัญชีผู้ดูแลระบบที่ seeder สร้างไว้: `admin@example.com` / `password123`
 
## ทีมผู้พัฒนา
 
| ชื่อ | รหัสนักศึกษา | หน้าที่ |
| --- | --- | --- |
| กมลพร เกตุแก้ว ([@imblackcatlover](https://github.com/imblackcatlover)) | 673380571-1 | ออกแบบฐานข้อมูล, ระบบลูกค้าและประวัติการซื้อ, รายละเอียด/แก้ไข/ลบใบรับสินค้า, ปรับ UI หน้า Login |
| พรีมภัทร ภาวัฒนวคุณ ([@144P75](https://github.com/144P75)) | 673380594-9 | ตั้งค่าโปรเจกต์และ repository, ออกแบบฐานข้อมูลและ migration, ระบบผู้ใช้, แก้ไขสินค้าใน Inventory, ระบบคำสั่งซื้อ |
| มุกดา บุญประจันทร์ ([@mukda9mm](https://github.com/mukda9mm)) | 673380598-1 | หน้าประวัติการขาย, เพิ่มบิลรับสินค้าและซัพพลายเออร์, รายละเอียดสินค้า |
| สรนันท์ บุสดี ([@lloganlrithm](https://github.com/lloganlrithm)) | 673380605-0 | ระบบ Inventory (ค้นหา กรอง หมวดหมู่สินค้า), หน้า Sales พร้อมตะกร้าสินค้าและใบเสร็จ, Dashboard |
 
อาจารย์ที่ปรึกษา: ผศ.ดร.พุธษดี ศิริแสงตระกูล

