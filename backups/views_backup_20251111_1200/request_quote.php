<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Request a Quote</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body { font-family: 'Poppins', sans-serif; background: #fff; color: #333; margin: 0; }
    .container { max-width: 600px; margin: 60px auto; background: #fff; border-radius: 12px; box-shadow: 0 2px 16px rgba(214,12,12,0.07); padding: 36px 28px; }
    h1 { color: #d60c0c; font-size: 2rem; margin-bottom: 18px; }
    p { color: #555; }
  </style>
</head>
<body>
  <div class="container">
    <h1>Request a Quote</h1>
    <form action="" method="post" style="display:flex;flex-direction:column;gap:18px;">
      <div style="display:flex;gap:18px;">
        <div style="flex:1;display:flex;flex-direction:column;">
          <label for="name" style="font-weight:600;margin-bottom:6px;">Name</label>
          <input type="text" id="name" name="name" required style="padding:10px 12px;border:1.5px solid #d60c0c;border-radius:6px;font-size:1em;">
        </div>
        <div style="flex:1;display:flex;flex-direction:column;">
          <label for="email" style="font-weight:600;margin-bottom:6px;">Email</label>
          <input type="email" id="email" name="email" required style="padding:10px 12px;border:1.5px solid #d60c0c;border-radius:6px;font-size:1em;">
        </div>
      </div>
      <div style="display:flex;gap:18px;">
        <div style="flex:1;display:flex;flex-direction:column;">
          <label for="phone" style="font-weight:600;margin-bottom:6px;">Phone</label>
          <input type="text" id="phone" name="phone" style="padding:10px 12px;border:1.5px solid #d60c0c;border-radius:6px;font-size:1em;">
        </div>
        <div style="flex:1;display:flex;flex-direction:column;">
          <label for="product" style="font-weight:600;margin-bottom:6px;">Product/Service</label>
          <input type="text" id="product" name="product" required style="padding:10px 12px;border:1.5px solid #d60c0c;border-radius:6px;font-size:1em;">
        </div>
      </div>
      <div style="display:flex;gap:18px;">
        <div style="flex:1;display:flex;flex-direction:column;">
          <label for="quantity" style="font-weight:600;margin-bottom:6px;">Quantity</label>
          <input type="number" id="quantity" name="quantity" min="1" style="padding:10px 12px;border:1.5px solid #d60c0c;border-radius:6px;font-size:1em;">
        </div>
      </div>
      <div style="display:flex;flex-direction:column;">
        <label for="message" style="font-weight:600;margin-bottom:6px;">Message</label>
        <textarea id="message" name="message" rows="4" style="padding:10px 12px;border:1.5px solid #d60c0c;border-radius:6px;font-size:1em;"></textarea>
      </div>
      <button type="submit" style="background:#d60c0c;color:#fff;font-weight:700;font-size:1.1em;padding:12px 0;border:none;border-radius:6px;cursor:pointer;margin-top:10px;">Submit Request</button>
    </form>
  </div>
</body>
</html>
