<div class="container">
    <div class="banner wow lightSpeedIn">
        <div class="row">
            <?php
                echo "<h3 class='title text-center'>BANNER- PNV 27</h3>";
                require_once __DIR__ . '/connect.php';
                $sql = "SELECT image FROM slides WHERE status=2";
                $result = mysqli_query($conn,$sql);
                
                while ($kq = mysqli_fetch_assoc($result)) {
                    
            ?>
            <div class="col-md-3 col-sm-4">
                <div class="thumbnail">
                    <div class="banner">
                        <?php
                            $bannerImage = ltrim((string) $kq['image'], '/\\');
                            $bannerFile = dirname(__DIR__) . DIRECTORY_SEPARATOR
                                . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $bannerImage);
                            $bannerUrl = ($bannerImage !== '' && file_exists($bannerFile))
                                ? '../' . $bannerImage
                                : '../images/background.jpg';
                        ?>
                        <img src="<?php echo htmlspecialchars($bannerUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Banner" width="100%"
                            height="160">
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</div>