# Maison Mocha Bakery

Website bán bánh và trang quản trị dùng Laravel 10, PHP và MongoDB. Dự án có hai dịch vụ Python tùy chọn cho dự báo doanh thu và kiểm duyệt bình luận.

## Chạy website

Chuẩn bị PHP 8.2 trở lên, Composer 2 và một MongoDB đang chạy hoặc một kết nối Atlas. Bật extension PHP `mongodb` dòng 1.21.x theo phiên bản trong `composer.lock`.

Với bản clone mới, chạy từ thư mục gốc của repo. Trên macOS và Linux, dùng `cp .env.example .env` thay cho lệnh `Copy-Item`.

```powershell
php --ri mongodb
composer install
Copy-Item .env.example .env
php artisan key:generate
```

Trong `.env`, điền `MONGODB_URI` và `MONGODB_DATABASE` cho môi trường của bạn. Mặc định dự án dùng `QL_CakeShop` trên `127.0.0.1:27017`. Dùng cơ sở dữ liệu đã có các collection của dự án để xem sản phẩm, đơn hàng và đăng nhập quản trị. Nếu dùng MongoDB mới, hãy nạp dữ liệu mẫu hoặc bản sao được phép sử dụng trước.

```powershell
php artisan serve --host=127.0.0.1 --port=8000
```

Mở `http://127.0.0.1:8000` cho cửa hàng hoặc `http://127.0.0.1:8000/admin` cho trang quản trị. Máy chủ Laravel phục vụ giao diện từ `public/`.

### Cấu hình tính năng tùy chọn

| Tính năng | Biến cần cấu hình trong `.env` |
| --- | --- |
| Đăng nhập Google | `GOOGLE_CLIENT_ID` |
| Chatbot Gemini | `CHATBOT_ENABLED=true`, `GEMINI_API_KEY`, `GEMINI_MODEL` |
| Email đặt lại mật khẩu | `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS`, `MAIL_FROM_NAME` |
| Webhook thanh toán SePay | `SEPAY_WEBHOOK_API_KEY`, `SEPAY_ACCOUNT_NUMBER` |
| Dự báo doanh thu | `FORECAST_API_URL`, `FORECAST_PORT`, `FORECAST_ENV`, `FORECAST_API_KEY` |

## Dự báo doanh thu

Dịch vụ đọc `.env` ở thư mục gốc. Để chạy lần đầu, dùng cơ sở dữ liệu có collection `DonHangs` với các đơn mô phỏng mang `isSynthetic: true` và ít nhất 49 ngày lịch sử. Lệnh huấn luyện đọc dữ liệu MongoDB và ghi mô hình vào `ai-forecast/models/`.

Mở một terminal riêng ở thư mục gốc.

```powershell
python -m venv ai-forecast/.venv
.\ai-forecast\.venv\Scripts\python.exe -m pip install -r ai-forecast/requirements.txt
.\ai-forecast\.venv\Scripts\python.exe ai-forecast/train_model.py
.\ai-forecast\.venv\Scripts\python.exe ai-forecast/main.py
```

Trên macOS và Linux, dùng `ai-forecast/.venv/bin/python` cho ba lệnh sau khi tạo môi trường ảo. Dịch vụ mặc định nghe tại `127.0.0.1:8001`. Kiểm tra `http://127.0.0.1:8001/health` rồi mở `/admin/forecast` trên website. Nếu đặt `FORECAST_API_KEY`, gửi header `Authorization: Bearer <key>` cho các yêu cầu trực tiếp đến API Python. Khi chạy ngoài môi trường local và testing, dịch vụ yêu cầu API key.

## Kiểm duyệt bình luận

Đặt hai mô hình cục bộ `tfidf_vectorizer.joblib` và `toxic_classifier.joblib` vào `backend/predict/`. Hai mô hình hiện có được tạo với scikit-learn 1.7.2. Mở terminal riêng ở thư mục gốc và chạy các lệnh sau.

```powershell
python -m venv backend/predict/.venv
.\backend\predict\.venv\Scripts\python.exe -m pip install flask flask-cors joblib scikit-learn==1.7.2
.\backend\predict\.venv\Scripts\python.exe backend/predict/app.py
```

Trên macOS và Linux, dùng `backend/predict/.venv/bin/python` cho hai lệnh sau khi tạo môi trường ảo. Trang đánh giá gọi dịch vụ trên cổng `5000`.

## Tài nguyên cục bộ

Ảnh, video và mô hình đã huấn luyện được lưu riêng khỏi Git. Để hiển thị đầy đủ giao diện, chép ảnh và video từ bản tài nguyên của dự án vào các đường dẫn gốc trong `public/assets/` và `public/admin/assets/` với tên file tương ứng. Video quy trình làm bánh dùng thư mục `public/assets/baking-process/videos/`. Bản giao diện tĩnh trong `frontend/` dùng các đường dẫn tương ứng trong `frontend/assets/` và `frontend/admin/assets/`.
