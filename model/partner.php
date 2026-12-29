<div class="container">
    <div class="banner wow bounceInLeft">
        <div class="row">
            <?php
                require_once __DIR__ . '/connect.php';
                $sql = "SELECT image FROM slides WHERE status=3";
                $result = mysqli_query($conn,$sql);
                
                while ($kq = mysqli_fetch_assoc($result)) {
                    
            ?>                        
                    <div class="col-md-2 col-sm-4">
                        <div class="thumbnail">
                            <div class="banner">
                                <?php
                                    $partnerImage = ltrim((string) $kq['image'], '/\\');
                                    $partnerFile = dirname(__DIR__) . DIRECTORY_SEPARATOR
                                        . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $partnerImage);
                                    $partnerUrl = ($partnerImage !== '' && file_exists($partnerFile))
                                        ? '../' . $partnerImage
                                        : '../images/background.jpg';
                                ?>
                                <img src="<?php echo htmlspecialchars($partnerUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Đối tác" width="100%" height="100">
                            </div>
                        </div>
                    </div>
                <?php } ?>
        </div>
    </div>
</div>