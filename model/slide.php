<?php
    require_once __DIR__ . '/connect.php';
    error_reporting(2);
    error_reporting(E_ALL);
    ini_set('display_error', 1);
    $result = mysqli_query($conn, "select image from slides where status = 1");
    if (!$result) die('Lỗi SQL:' . mysqli_error($conn));
    $slides = mysqli_fetch_all($result, MYSQLI_ASSOC);
?>
<content>
    <div class="container">
        <div class=" col-sm-12 col-md-12 wow zoomIn">
            <div id="myCarousel" class="carousel slide" data-ride="carousel">
                <!-- Indicators -->
                <ol class="carousel-indicators">
                    <?php foreach ($slides as $index => $slide): ?>
                    <li data-target="#myCarousel" data-slide-to="<?php echo $index; ?>" class="<?php echo $index === 0 ? 'active' : ''; ?>" style="width:64px; height:44px; margin:0 3px; padding:0; border-radius:0; overflow:hidden;">
                        <?php
                            $slideImage = ltrim((string) $slide['image'], '/\\');
                            $slideFile = dirname(__DIR__) . DIRECTORY_SEPARATOR
                                . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $slideImage);
                            $slideUrl = ($slideImage !== '' && file_exists($slideFile))
                                ? '../' . $slideImage
                                : '../images/background.jpg';
                        ?>
                        <img src="<?php echo htmlspecialchars($slideUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Ảnh trình chiếu <?php echo $index + 1; ?>" style="display:block; width:100%; height:100%; object-fit:cover;">
                    </li>
                    <?php endforeach; ?>
                </ol>

                <!-- Wrapper for slides -->
                <div class="carousel-inner">
                    <?php
                            $sql = "SELECT image FROM slides WHERE status=1";
                            $result = mysqli_query($conn,$sql);
                            if ($result == true)
                            {
                                $i = 0;
                                while ($kq = mysqli_fetch_assoc($result))
                                {
                                    $i++;
                        ?>
                    <div class="item" id="<?php if(isset($i)) echo "a".$i?>">
                        <?php
                            $slideImage = ltrim((string) $kq['image'], '/\\');
                            $slideFile = dirname(__DIR__) . DIRECTORY_SEPARATOR
                                . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $slideImage);
                            $slideUrl = ($slideImage !== '' && file_exists($slideFile))
                                ? '../' . $slideImage
                                : '../images/background.jpg';
                        ?>
                        <img src="<?php echo htmlspecialchars($slideUrl, ENT_QUOTES, 'UTF-8'); ?>" alt="Slideshow" style="width:100%; height: 100%;">
                    </div>
                    <?php } } ?>
                </div>

                <!-- Left and right controls -->
                <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                    <!-- <span class="fa fa-chevron-left"></span> -->
                    <span class="sr-only">Previous</span>
                </a>
                <a class="right carousel-control" href="#myCarousel" data-slide="next">
                    <!-- <span class="fa fa-chevron-right"></span> -->
                    <span class="sr-only">Next</span>
                </a>
            </div>
        </div><!-- /col -->
    </div><!-- /row -->

    <script type="text/javascript">
    var e = document.getElementById('a1');
    e.classList.add("active");
    </script>

    </div><!-- /container -->
</content>