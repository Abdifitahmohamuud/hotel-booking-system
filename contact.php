<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Grand Horizon</title>
</head>
<body style="margin: 0; font-family: 'Segoe UI', sans-serif; background-color: #f4f7f6;">

    <?php include 'includes/nav.php'; ?>

    <section style="max-width: 1100px; margin: 80px auto; padding: 20px;">
        <div style="text-align: center; margin-bottom: 50px;">
            <h1 style="font-size: 2.5rem; color: #2d3436;">Get In Touch</h1>
            <p style="color: #636e72;">Ma qabtaa wax su'aal ah? Fadlan fariin noogu soo reeb.</p>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;">
            
            <div style="background: #2d3436; color: white; padding: 40px; border-radius: 15px;">
                <h3 style="color: #d4af37;">Contact Information</h3>
                <p style="margin: 20px 0; opacity: 0.8;">📍 123 Luxury Street, Mogadishu, Somalia</p>
                <p style="margin: 20px 0; opacity: 0.8;">📞 +252 61 XXXXXXX</p>
                <p style="margin: 20px 0; opacity: 0.8;">✉️ info@grandhorizon.com</p>
                
                <div style="margin-top: 40px;">
                    <h4 style="color: #d4af37;">Working Hours</h4>
                    <p style="font-size: 0.9rem; opacity: 0.7;">24/7 Service for Reservations</p>
                </div>
            </div>

            <div style="background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.05);">
                <form action="contact_process.php" method="POST">
                    <div style="margin-bottom: 20px;">
                        <input type="text" placeholder="Your Name" required style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 5px; outline: none;">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <input type="email" placeholder="Your Email" required style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 5px; outline: none;">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <textarea rows="5" placeholder="Your Message" required style="width: 100%; padding: 12px; border: 1px solid #dfe6e9; border-radius: 5px; outline: none;"></textarea>
                    </div>
                    <button type="submit" style="width: 100%; padding: 14px; background: #d4af37; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer;">SEND MESSAGE</button>
                </form>
            </div>

        </div>
    </section>

</body>
</html>