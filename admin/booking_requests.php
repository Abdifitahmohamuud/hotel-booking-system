<?php
require_once '../config/db.php';

// --- APPROVE BOOKING REQUEST ---
if (isset($_GET['approve_id'])) {
    $req_id = intval($_GET['approve_id']);
    $req    = $conn->query("SELECT * FROM booking_requests WHERE id = $req_id");

    if ($req && $req->num_rows > 0) {
        $data       = $req->fetch_assoc();
        $room_id    = $data['room_id'];
        $guest_name = $conn->real_escape_string($data['guest_name']);
        $check_in   = $data['check_in'];
        $check_out  = $data['check_out'];

        $hotel_id = (int)$_SESSION['hotel_id'];
        $insert = "INSERT INTO bookings (room_id, hotel_id, guest_name, check_in, check_out, status) 
                   VALUES ($room_id, $hotel_id, '$guest_name', '$check_in', '$check_out', 'active')";

        if ($conn->query($insert)) {
            $conn->query("UPDATE rooms SET status='occupied' WHERE id=$room_id");
            $conn->query("DELETE FROM booking_requests WHERE id=$req_id");
            echo "<script>alert('Booking-ka waa la ansixiyey!'); window.location='home.php?page=booking_requests';</script>";
            exit();
        }
    }
}

// --- REJECT / DELETE BOOKING REQUEST ---
if (isset($_GET['delete_id'])) {
    $req_id = intval($_GET['delete_id']);
    $hotel_id = (int)$_SESSION['hotel_id'];
    $conn->query("DELETE FROM booking_requests WHERE id=$req_id AND hotel_id=$hotel_id");
    echo "<script>window.location='home.php?page=booking_requests';</script>";
    exit();
}

// Fetch all requests
$hotel_id = (int)$_SESSION['hotel_id'];
$requests = $conn->query("SELECT br.*, r.room_no, r.type, r.price 
                           FROM booking_requests br 
                           JOIN rooms r ON br.room_id = r.id 
                           WHERE br.hotel_id = $hotel_id
                           ORDER BY br.created_at DESC");
?>

<style>
    .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
    .page-header h3 { margin: 0; color: #2d3436; }
    .req-table { width: 100%; border-collapse: collapse; background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
    .req-table th { background: #2d3436; color: white; padding: 14px 15px; text-align: left; font-weight: 600; }
    .req-table td { padding: 15px; border-bottom: 1px solid #f0f0f0; vertical-align: middle; }
    .room-badge { background: #e1f5fe; color: #01579b; padding: 5px 12px; border-radius: 20px; font-size: 0.82rem; font-weight: 700; display: inline-block; }
    .date-block strong { display: block; font-size: 0.85rem; color: #2d3436; }
    .date-block small { color: #636e72; font-size: 0.8rem; }
    .action-btn { padding: 7px 14px; border-radius: 8px; text-decoration: none; font-size: 0.82rem; font-weight: 700; display: inline-block; transition: opacity 0.2s; }
    .action-btn:hover { opacity: 0.85; }
    .btn-approve { background: #27ae60; color: white; }
    .btn-reject  { background: #eb4d4b; color: white; }
    .pending-badge { background: #fff3cd; color: #856404; padding: 4px 10px; border-radius: 20px; font-size: 0.78rem; font-weight: 600; }
    .empty-state { text-align: center; padding: 60px; color: #aaa; }
    .empty-state div { font-size: 3rem; margin-bottom: 10px; }
    .price-tag { color: #27ae60; font-weight: 700; font-size: 0.9rem; }
</style>

<div class="page-header">
    <h3>📥 Booking Requests</h3>
    <span class="pending-badge">
        ⏳ <?= $requests ? $requests->num_rows : 0 ?> Pending
    </span>
</div>

<table class="req-table">
    <thead>
        <tr>
            <th>Guest Info</th>
            <th>Room</th>
            <th>Stay Period</th>
            <th>Price</th>
            <th>Requested At</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody>
        <?php if ($requests && $requests->num_rows > 0): ?>
            <?php while ($row = $requests->fetch_assoc()):
                $nights = (new DateTime($row['check_in']))->diff(new DateTime($row['check_out']))->days;
                $total  = $nights * $row['price'];
            ?>
            <tr>
                <td>
                    <strong style="display:block; color:#2d3436; margin-bottom:3px;"><?= htmlspecialchars($row['guest_name']) ?></strong>
                    <small style="color:#636e72;">📞 <?= htmlspecialchars($row['phone']) ?></small>
                </td>
                <td>
                    <span class="room-badge">Room <?= htmlspecialchars($row['room_no']) ?></span>
                    <small style="display:block; color:#636e72; margin-top:4px;"><?= htmlspecialchars($row['type']) ?></small>
                </td>
                <td>
                    <div class="date-block">
                        <strong>📅 In: <?= date('d M Y', strtotime($row['check_in'])) ?></strong>
                        <strong>📅 Out: <?= date('d M Y', strtotime($row['check_out'])) ?></strong>
                        <small><?= $nights ?> night<?= $nights != 1 ? 's' : '' ?></small>
                    </div>
                </td>
                <td>
                    <span class="price-tag">$<?= number_format($row['price'], 2) ?>/night</span><br>
                    <small style="color:#636e72;">Total: $<?= number_format($total, 2) ?></small>
                </td>
                <td style="color:#636e72; font-size:0.85rem;"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                <td style="text-align:center;">
               <a href="home.php?page=booking_requests&approve_id=<?= $row['id'] ?>"
   onclick="return confirm('Ma hubtaa inaad ansixiso codsigan?')"
   class="action-btn btn-approve">✅ Approve</a>

<a href="home.php?page=booking_requests&delete_id=<?= $row['id'] ?>"
   onclick="return confirm('Ma hubtaa inaad diido codsigan?')"
   class="action-btn btn-reject">❌ Reject</a>
                </td>
            </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <div>📭</div>
                        <strong>Ma jiraan codsiyada cusub</strong>
                        <p style="margin:5px 0 0; font-size:0.9rem;">Dhamaan codsiyada booking-ga waa la ansixiyey ama la tirtiray.</p>
                    </div>
                </td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>