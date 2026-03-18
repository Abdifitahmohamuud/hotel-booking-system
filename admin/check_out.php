<?php
require_once '../config/db.php';

// 1. LOGIC-GA CHECK-OUT (PROCESS)
if (isset($_POST['process_checkout'])) {
    $booking_id = intval($_POST['booking_id']);
    $room_id = intval($_POST['room_id']);
    $payment_method = $_POST['payment_method']; // <--- QAYBTA CUSUB (Nooca Lacag bixinta)

    // Soo saar xogta qolka iyo goorta uu macmiilku soo galay
    $query = "SELECT b.guest_name, b.check_in, r.price 
              FROM bookings b 
              JOIN rooms r ON b.room_id = r.id 
              WHERE b.id = $booking_id";
    
    $result = $conn->query($query);
    
    if ($row = $result->fetch_assoc()) {
        $guest_name = $row['guest_name'];
        $check_in_date = new DateTime($row['check_in']);
        $today = new DateTime(date('Y-m-d')); 
        
        // Xisaabi maalmaha
        $interval = $check_in_date->diff($today);
        $days = $interval->days;

        // Shuruud: 0 to 1 day rule
        if ($days <= 0) {
            $days = 1;
        }

        $price_per_night = $row['price'];
        $total_bill = $days * $price_per_night;
        $formatted_bill = number_format($total_bill, 2);

        // --- QAYBTA CUSUB: KU DAR TABLE-KA FINANCE (Halkan ayaan ku darnay payment_method) ---
        $insert_finance = "INSERT INTO finance (booking_id, guest_name, amount_paid, stay_duration, payment_method) 
                           VALUES ($booking_id, '$guest_name', $total_bill, $days, '$payment_method')";
        
        if ($conn->query($insert_finance)) {
            // 2. UPDATE DATABASE (Bookings & Rooms)
            $actual_checkout_time = date('Y-m-d H:i:s');
            
            $update_booking = "UPDATE bookings SET 
                                status = 'completed', 
                                check_out = '$actual_checkout_time' 
                               WHERE id = $booking_id";
            
            $update_room = "UPDATE rooms SET status = 'available' WHERE id = $room_id";

            if ($conn->query($update_booking) && $conn->query($update_room)) {
                echo "<script>
                        alert('Check-out Dhammaystiran!\\n----------------------------\\nMacmiilka: $guest_name\\nNooca Lacagta: $payment_method\\nWadarta Biilka: $$formatted_bill'); 
                        window.location.href = window.location.href;
                      </script>";
            }
        }
    }
}

// 2. SOO SAAR MACAAMIISHA HADDA DEGGEN (ACTIVE)
$occupants = $conn->query("SELECT b.*, r.room_no, r.id as room_id, r.type, r.price 
                            FROM bookings b 
                            JOIN rooms r ON b.room_id = r.id 
                            WHERE b.status = 'active'
                            ORDER BY b.check_in ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Current Occupants & Check-out</title>
</head>
<body style="font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; padding: 20px;">

    <div style="max-width: 1100px; margin: 0 auto;">
        <h3 style="margin-bottom: 25px; color: #2c3e50; border-bottom: 2px solid #d4af37; display: inline-block; padding-bottom: 5px;">
            Macaamiisha Hadda Deggan (Current Occupants)
        </h3>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
            
            <?php if ($occupants->num_rows > 0): ?>
                <?php while($guest = $occupants->fetch_assoc()): ?>
                    <div style="background: #fff; padding: 20px; border: 1px solid #eee; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); position: relative;">
                        
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                            <span style="background: #d4af37; color: #fff; padding: 5px 12px; border-radius: 6px; font-weight: bold; font-size: 14px;">
                                Room <?php echo $guest['room_no']; ?>
                            </span>
                            <span style="font-size: 13px; font-weight: bold; color: #27ae60;">
                                $<?php echo number_format($guest['price'], 2); ?> / night
                            </span>
                        </div>

                        <div style="margin-bottom: 15px;">
                            <h4 style="margin: 0; color: #2d3436; font-size: 18px;"><?php echo htmlspecialchars($guest['guest_name']); ?></h4>
                            <p style="margin: 5px 0; font-size: 13px; color: #636e72;">Category: <?php echo $guest['type']; ?></p>
                        </div>

                        <div style="background: #fdfdfd; border: 1px dashed #ddd; padding: 10px; border-radius: 8px; margin-bottom: 20px;">
                            <p style="margin: 0; font-size: 13px; color: #2d3436;">
                                <strong>Check-in:</strong> <?php echo date('M d, Y', strtotime($guest['check_in'])); ?>
                            </p>
                        </div>

                        <form action="" method="POST">
                            <input type="hidden" name="booking_id" value="<?php echo $guest['id']; ?>">
                            <input type="hidden" name="room_id" value="<?php echo $guest['room_id']; ?>">
                            
                            <div style="margin-bottom: 15px;">
                                <label style="display: block; font-size: 13px; font-weight: bold; margin-bottom: 5px; color: #34495e;">Nooca Lacag Bixinta:</label>
                                <select name="payment_method" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ccc; background: #fff; cursor: pointer;">
                                    <option value="">Dooro habka lacagta...</option>
                                    <option value="EVC Plus">EVC Plus</option>
                                    <option value="eDahab">eDahab</option>
                                    <option value="Premier Wallet">Premier Wallet</option>
                                    <option value="Master Card">Master Card</option>
                                    <option value="Visa Card">Visa Card</option>
                                    <option value="Cash">Cash (Lacag Cadaan ah)</option>
                                </select>
                            </div>

                            <button type="submit" name="process_checkout" 
                                    onclick="return confirm('Ma hubtaa inaad ka saarto macmiilkan qolka oo aad xisaabiso biilka maanta?')"
                                    style="width: 100%; background: #27ae60; color: white; border: none; padding: 12px; border-radius: 8px; font-weight: bold; cursor: pointer; transition: 0.3s; font-size: 14px;">
                                Fuli Check-Out & Xisaabi Biilka
                            </button>
                        </form>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; background: #fff; padding: 50px; text-align: center; border-radius: 12px; border: 1px solid #eee;">
                    <p style="color: #95a5a6; font-size: 16px;">Hadda ma jiraan macaamiil deggan qolalka hotelka.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>

</body>
</html>