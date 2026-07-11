<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>إعادة تعيين كلمة المرور</title>
<style>
  body { font-family: Arial, sans-serif; background: #F5F7FB; margin: 0; padding: 40px 20px; direction: rtl; }
  .container { max-width: 560px; margin: 0 auto; background: white; border-radius: 24px; overflow: hidden; box-shadow: 0 10px 40px rgba(0,0,0,0.08); }
  .header { background: linear-gradient(135deg, #243F6A, #20505B); padding: 40px; text-align: center; }
  .logo { width: 60px; height: 60px; background: rgba(255,255,255,0.15); border-radius: 16px; margin: 0 auto 16px; display: flex; align-items: center; justify-content: center; }
  .logo span { color: white; font-size: 24px; font-weight: 900; }
  .header h1 { color: white; font-size: 22px; margin: 0; }
  .header p { color: rgba(255,255,255,0.7); font-size: 13px; margin: 8px 0 0; }
  .body { padding: 40px; }
  .greeting { font-size: 16px; color: #1F2937; font-weight: 600; margin-bottom: 16px; }
  .text { font-size: 14px; color: #6B7280; line-height: 1.8; margin-bottom: 24px; }
  .btn { display: block; text-align: center; background: #2FAE66; color: white; text-decoration: none; padding: 16px 32px; border-radius: 14px; font-size: 15px; font-weight: 700; margin: 24px 0; }
  .warning { background: #FEF3C7; border: 1px solid #F59E0B; border-radius: 12px; padding: 16px; font-size: 13px; color: #92400E; margin: 24px 0; }
  .link-box { background: #F5F7FB; border-radius: 12px; padding: 12px 16px; font-size: 11px; color: #6B7280; word-break: break-all; margin-top: 16px; }
  .footer { background: #121828; padding: 24px 40px; text-align: center; }
  .footer p { color: #9CA3AF; font-size: 12px; margin: 0; }
</style>
</head>
<body>
<div class="container">
  <div class="header">
    <div class="logo"><span>م</span></div>
    <h1>إعادة تعيين كلمة المرور</h1>
    <p>منصة مسار — MASAR PLATFORM</p>
  </div>
  <div class="body">
    <p class="greeting">مرحباً {{ $user->name }}،</p>
    <p class="text">
      تلقينا طلباً لإعادة تعيين كلمة المرور الخاصة بحسابك في منصة مسار.
      اضغط على الزر أدناه لإنشاء كلمة مرور جديدة.
    </p>
    <a href="{{ $resetUrl }}" class="btn">إعادة تعيين كلمة المرور</a>
    <div class="warning">
      ⚠️ <strong>تنبيه:</strong> هذا الرابط صالح لمدة 60 دقيقة فقط من وقت الإرسال.
      إذا لم تطلب إعادة التعيين، تجاهل هذه الرسالة.
    </div>
    <p class="text">إذا لم يعمل الزر، انسخ الرابط التالي وضعه في متصفحك:</p>
    <div class="link-box">{{ $resetUrl }}</div>
  </div>
  <div class="footer">
    <p>© منصة مسار التعليمية — جميع الحقوق محفوظة</p>
  </div>
</div>
</body>
</html>
