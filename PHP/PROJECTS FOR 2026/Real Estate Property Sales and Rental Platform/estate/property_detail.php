<?php
include 'includes/db_connect.php';
include 'includes/header.php';

if(!isset($_GET['id'])) {
    header("Location: properties.php");
    exit();
}

$id = $conn->real_escape_string($_GET['id']);
$sql = "SELECT p.*, u.name as agent_name, u.email as agent_email, u.phone as agent_phone 
        FROM properties p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.id = '$id'";
$result = $conn->query($sql);

if($result->num_rows == 0) {
    echo "<div class='container' style='padding:100px; text-align:center;'><h2>Property not found.</h2></div>";
    exit();
}

$property = $result->fetch_assoc();

// Check favorite status
$is_fav = false;
if(isset($_SESSION['user_id'])) {
    $uid = $_SESSION['user_id'];
    $check_fav = $conn->query("SELECT id FROM favorites WHERE user_id='$uid' AND property_id='$id'");
    if($check_fav->num_rows > 0) $is_fav = true;
}

// Fetch images
$img_sql = "SELECT image_path FROM property_images WHERE property_id='$id'";
$img_res = $conn->query($img_sql);
?>

<div class="container" style="padding: 60px 20px;">
    <div style="background: var(--card-bg); border-radius: 20px; overflow: hidden; border: 1px solid var(--glass-border);">
        <!-- Basic Gallery (Just showing all images stacked for now or grid) -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 10px; padding: 10px;">
            <?php 
            if($img_res->num_rows > 0) {
                while($img = $img_res->fetch_assoc()) {
                    echo '<img src="'.htmlspecialchars($img['image_path']).'" style="width:100%; height:400px; object-fit:cover; border-radius:10px;">';
                }
            } else {
                 echo '<img src="images/placeholder.svg" style="width:100%; height:400px; object-fit:cover; border-radius:10px;">';
            }
            ?>
        </div>
        
        <div style="padding: 40px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 20px;">
                <div>
                    <h1 style="font-size: 2.5rem; margin-bottom: 10px; display: flex; align-items: center; gap: 15px;">
                        <?php 
                        // Get Like Count
                        $like_count = $conn->query("SELECT COUNT(*) as c FROM favorites WHERE property_id='$id'")->fetch_assoc()['c'];
                        ?>
                        <?php echo htmlspecialchars($property['title']); ?>
                        
                        <?php if(isset($_SESSION['user_id'])): ?>
                            <?php if($_SESSION['role'] == 'user'): ?>
                                <a href="toggle_favorite.php?id=<?php echo $property['id']; ?>" class="btn btn-outline" style="padding: 8px 12px; border-radius: 50%; border: none; background: rgba(255,255,255,0.1);">
                                    <i class="<?php echo $is_fav ? 'fas' : 'far'; ?> fa-heart" style="color: <?php echo $is_fav ? '#ec4899' : 'white'; ?>;"></i>
                                </a>
                            <?php else: ?>
                                <span style="font-size: 1rem; color: #ec4899; background: rgba(236, 72, 153, 0.1); padding: 5px 12px; border-radius: 20px; border: 1px solid rgba(236, 72, 153, 0.3);">
                                    <i class="fas fa-heart"></i> <?php echo $like_count; ?> Likes
                                </span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </h1>
                    <div style="color: var(--text-muted); font-size: 1.1rem; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($property['location']); ?>
                        <span style="background: rgba(255,255,255,0.1); padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; border: 1px solid var(--glass-border); text-transform:uppercase;"><?php echo htmlspecialchars($property['type']); ?></span>
                    </div>
                </div>
                <div style="text-align: right;">
                    <div style="font-size: 2.5rem; font-weight: 700; color: var(--primary);">₹<?php echo number_format($property['price']); ?></div>
                    <div style="color: var(--success); font-weight: 600; text-transform: uppercase;"><?php echo $property['status']; ?></div>
                </div>
            </div>

            <hr style="border: 0; border-top: 1px solid var(--glass-border); margin: 30px 0;">

            <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 40px;">
                <div>
                    <h3 style="margin-bottom: 20px;">Description</h3>
                    <p style="color: var(--text-muted); line-height: 1.8; margin-bottom: 30px;">
                        <?php echo nl2br(htmlspecialchars($property['description'])); ?>
                    </p>

                    <h3 style="margin-bottom: 20px;">Amenities</h3>
                    <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                        <?php 
                        $amenities = explode(',', $property['amenities']);
                        foreach($amenities as $amenity): 
                            $amenity = trim($amenity);
                            if($amenity):
                        ?>
                            <span style="background: rgba(79, 70, 229, 0.1); color: var(--primary); padding: 8px 16px; border-radius: 30px; font-weight: 500;">
                                <i class="fas fa-check-circle" style="margin-right: 5px;"></i> <?php echo htmlspecialchars($amenity); ?>
                            </span>
                        <?php endif; endforeach; ?>
                    </div>
                </div>

                <!-- Public Inquiries Section -->
                <div style="margin-top: 40px;">
                    <h3 style="margin-bottom: 20px;">Previous Inquiries</h3>
                    <?php 
                    $public_inquiries = $conn->query("SELECT i.*, u.name as user_name FROM inquiries i JOIN users u ON i.user_id = u.id WHERE i.property_id='$id' ORDER BY i.created_at ASC");
                    
                    if($public_inquiries->num_rows > 0):
                        while($pi = $public_inquiries->fetch_assoc()):
                    ?>
                    <div style="background: rgba(255,255,255,0.02); padding: 20px; border-radius: 12px; margin-bottom: 15px; border: 1px solid var(--glass-border);">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 10px;">
                            <strong style="color: var(--primary);"><?php echo htmlspecialchars($pi['user_name']); ?></strong>
                            <small style="color: var(--text-muted);"><?php echo date('M d, Y', strtotime($pi['created_at'])); ?></small>
                        </div>
                        <p style="margin-bottom: 10px;"><?php echo nl2br(htmlspecialchars($pi['message'])); ?></p>
                        
                        <?php if(!empty($pi['reply'])): ?>
                            <div style="background: rgba(79, 70, 229, 0.1); padding: 15px; border-radius: 8px; margin-top: 10px; border-left: 3px solid var(--primary);">
                                <div style="font-weight: bold; margin-bottom: 5px; font-size: 0.9rem;">Agent Reply:</div>
                                <?php echo nl2br(htmlspecialchars($pi['reply'])); ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <?php 
                        endwhile;
                    else: 
                    ?>
                        <p style="color: var(--text-muted);">No inquiries yet. Be the first to ask!</p>
                    <?php endif; ?>
                </div>
                
                <!-- Agent Contact Box -->
                <div style="background: rgba(255,255,255,0.03); padding: 30px; border-radius: 20px; border: 1px solid var(--glass-border); height: fit-content;">
                    <h3 style="margin-bottom: 20px;">Contact Agent</h3>
                    <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 20px;">
                        <div style="width: 50px; height: 50px; background: var(--primary); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; font-weight: bold;">
                            <?php echo strtoupper(substr($property['agent_name'], 0, 1)); ?>
                        </div>
                        <div>
                            <div style="font-weight: 600; font-size: 1.1rem;"><?php echo htmlspecialchars($property['agent_name']); ?></div>
                            <div style="color: var(--text-muted); font-size: 0.9rem;">Real Estate Agent</div>
                        </div>
                    </div>
                    
                    <div style="margin-bottom: 20px; font-size: 0.95rem; color: var(--text-muted);">
                        <div style="margin-bottom: 10px;"><i class="fas fa-phone" style="width: 25px;"></i> <?php echo htmlspecialchars($property['agent_phone']); ?></div>
                        <div><i class="fas fa-envelope" style="width: 25px;"></i> <?php echo htmlspecialchars($property['agent_email']); ?></div>
                    </div>

                    <?php if(isset($_SESSION['user_id'])): ?>
                        <?php if($_SESSION['role'] == 'user'): ?>
                            <?php if(isset($_GET['inquiry']) && $_GET['inquiry'] == 'success'): ?>
                                <div style="color: var(--success); margin-bottom: 10px;">Message sent successfully!</div>
                            <?php endif; ?>
                            
                            <form action="send_inquiry.php" method="post">
                                <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">
                                <textarea name="message" class="form-control" rows="3" placeholder="I am interested in this property..." style="margin-bottom: 15px;" required></textarea>
                                <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                            </form>
                            
                            <hr style="border: 0; border-top: 1px solid var(--glass-border); margin: 20px 0;">
                            
                            <h4 style="margin-bottom: 15px;">Book a Site Visit</h4>
                             <?php if(isset($_GET['booked']) && $_GET['booked'] == 'success'): ?>
                                <div style="color: var(--success); margin-bottom: 10px;">Visit request sent!</div>
                            <?php endif; ?>
                            <form action="book_visit.php" method="post">
                                <input type="hidden" name="property_id" value="<?php echo $property['id']; ?>">
                                <input type="date" name="visit_date" class="form-control" style="margin-bottom: 15px;" required min="<?php echo date('Y-m-d'); ?>">
                                <button type="submit" class="btn btn-outline" style="width: 100%;">Request Visit</button>
                            </form>
                        <?php else: ?>
                            <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 10px; color: var(--text-muted); text-align: center;">
                                <i class="fas fa-info-circle"></i> Administrators and Agents cannot book or inquire about properties.
                            </div>
                        <?php endif; ?>

                    <?php else: ?>
                        <a href="login.php" class="btn btn-primary" style="width: 100%; text-align: center;">Login to Contact</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

