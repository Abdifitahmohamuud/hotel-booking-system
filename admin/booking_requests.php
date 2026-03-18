<?php
// 1. Marka hore ku dar xiriirka database-ka
require_once '../config/db.php';

// --- 2. LOGIC-GA APPROVE ---
if (isset($_GET['approve_id'])) {
    $req_id = intval($_GET['approve_id']);
    
    // Soo saar xogta codsiga
    $req_query = $conn->query("SELECT * FROM booking_requests WHERE id = $req_id");
    
    if ($req_query && $req_query->num_rows > 0) {
        $data = $req_query->fetch_assoc();
        
        $room_id    = $data['room_id'];
        $guest_name = $conn->real_escape_string($data['guest_name']);
        $check_in   = $data['check_in'];
        $check_out  = $data['check_out'];

        // A. Ku dar Bookings
        $insert_sql = "INSERT INTO bookings (room_id, guest_name, check_in, check_out, status) 
                       VALUES ($room_id, '$guest_name', '$check_in', '$check_out', 'active')";
        
        if ($conn->query($insert_sql)) {
            // B. Xir qolka
            $conn->query("UPDATE rooms SET status = 'occupied' WHERE id = $room_id");
            
            // C. Tirtir codsigii hore
            $conn->query("DELETE FROM booking_requests WHERE id = $req_id");

            // D. Refresh bogga adigoo isticmaalaya header si isbadalku u muuqdo
          
            exit();
        }
    }
}

// --- 3. LOGIC-GA DELETE ---
if (isset($_GET['delete_id'])) {
    $req_id = intval($_GET['delete_id']);
    if ($conn->query("DELETE FROM booking_requests WHERE id = $req_id")) {
        header("Location: booking_requests.php?msg=deleted");
        exit();
    }
}

// 4. SOO SAAR XOGTA CUSUB (Tani waa inay danbeysaa si xogtii la tirtiray aysan u soo muuqan)
$requests = $conn->query("SELECT br.*, r.room_no, r.price 
                           FROM booking_requests br 
                           JOIN rooms r ON br.room_id = r.id 
                           ORDER BY br.created_at DESC");
?>

<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Booking Requests Management</title>
</head>
<body style="font-family: 'Segoe UI', Tahoma, sans-serif; background: #f4f7f6; padding: 30px;">

<div style="max-width: 1000px; margin: 0 auto; background: white; padding: 25px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05);">
    
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #d4af37; padding-bottom: 10px; margin-bottom: 20px;">
        <h2 style="color: #2d3436; margin: 0;">📩 Codsiyada Boos-qabsashada</h2>
        <?php if(isset($_GET['msg'])): ?>
            <span style="background: #d1edda; color: #155724; padding: 5px 15px; border-radius: 20px; font-size: 0.8rem;">
                Action guul ayuu ku dhammaaday!
            </span>
        <?php endif; ?>
    </div>

    

    <table style="width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="background: #f8f9fa; text-align: left;">
                <th style="padding: 15px; border-bottom: 2px solid #eee;">Macmiilka</th>
                <th style="padding: 15px; border-bottom: 2px solid #eee;">Qolka</th>
                <th style="padding: 15px; border-bottom: 2px solid #eee;">Check In/Out</th>
                <th style="padding: 15px; border-bottom: 2px solid #eee; text-align: center;">Go'aan</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($requests && $requests->num_rows > 0): ?>
                <?php while($row = $requests->fetch_assoc()): ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px;">
                        <strong style="display: block; color: #2d3436;"><?= htmlspecialchars($row['guest_name']) ?></strong>
                        <small style="color: #636e72;">📞 <?= $row['phone'] ?></small>
                    </td>
                    <td style="padding: 15px;">
                        <span style="background: #e1f5fe; color: #01579b; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem; font-weight: bold;">
                            Room <?= $row['room_no'] ?>
                        </span>
                    </td>
                    <td style="padding: 15px; font-size: 0.85rem; color: #2d3436;">
                        <strong>In:</strong> <?= date('d M, Y', strtotime($row['check_in'])) ?><br>
                        <strong>Out:</strong> <?= date('d M, Y', strtotime($row['check_out'])) ?>
                    </td>
                    <td style="padding: 15px; text-align: center;">
                        <a href="booking_requests.php?approve_id=<?= $row['id'] ?>" 
                           onclick="return confirm('Ma hubtaa inaad aqbasho codsigan?')"
                           style="background: #27ae60; color: white; padding: 8px 12px; text-decoration: none; border-radius: 6px; font-size: 0.8rem; font-weight: bold; margin-right: 5px; display: inline-block;">
                           Approve ✅
                        </a>
                        
                        <a href="booking_requests.php?delete_id=<?= $row['id'] ?>" 
                           onclick="return confirm('Ma hubtaa inaad tirtirto codsigan?')"
                           style="background: #eb4d4b; color: white; padding: 8px 12px; text-decoration: none; border-radius: 6px; font-size: 0.8rem; font-weight: bold; display: inline-block;">
                           Delete 🗑️
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="padding: 50px; text-align: center; color: #95a5a6;">
                        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076432.png" width="50" style="opacity: 0.3; margin-bottom: 10px;"><br>
                        Hadda ma jiraan codsiyo cusub oo sugaya.
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>