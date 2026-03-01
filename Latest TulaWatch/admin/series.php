<?php
    $search_query = isset($_GET["qr"]) ? $_GET["qr"] : "";
    include 'inc/head.php';
?>

<body>
    <!-- sidebar -->
    <?php include 'inc/sidebar.php';?>
    <!-- end sidebar -->

    <!-- main content -->
    <section class="section section--head section--head-fixed section--gradient section--details-bg">
        <main class="main">
            <div class="container-fluid">
                <div class="row">
                    <!-- main title -->
                    <div class="col-12">
                        <div class="main__title">
                            <h2>Series</h2>
                            <span class="main__title-stat">
                                <?php
                                $sql = "SELECT COUNT(*) AS total FROM tula_series";
                                if (!empty($search_query)) {
                                    $sql .= " WHERE serie_title LIKE '%" . $search_query . "%'";
                                }

                                if ($result = $link->query($sql)) {
                                    $row = $result->fetch_assoc();
                                    echo $row['total'] . ' Total Series';
                                    $result->free();
                                }
                                ?>
                            </span>
                            <span class="main__title-stat">Manage series or parents</span>

                            <div class="main__title-wrap">
                                <!-- filter sort 
                                <div class="filter" id="filter__sort">
                                    <span class="filter__item-label">Sort by:</span>

                                    <div class="filter__item-btn dropdown-toggle" role="navigation" id="filter-sort"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <input type="button" value="Date created">
                                        <span></span>
                                    </div>

                                    <ul class="filter__item-menu dropdown-menu scrollbar-dropdown"
                                        aria-labelledby="filter-sort">
                                        <li>Date created</li>
                                        <li>Upload year</li>
                                        <li>Views</li>
                                    </ul>
                                </div>
                                 end filter sort -->

                                <!-- + New Item Button -->
                                <a href="new-serie.php" class="modal__btn modal__btn--apply">+ New Item</a>
                                <!-- end + New Item Button -->

                                <!-- search -->
                                <form action="" method="GET" class="main__title-form">
                                    <input type="text" name="qr" placeholder="Find series to manage..."
                                        value="<?php echo htmlspecialchars($search_query); ?>">
                                    <button type="submit">
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="8.25998" cy="8.25995" r="7.48191" stroke="#2F80ED"
                                                stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round"></circle>
                                            <path
                                                d="M13.4637 13.8523L16.3971 16.778"
                                                stroke="#2F80ED" stroke-width="1.5"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"></path>
                                        </svg>
                                    </button>
                                </form>
                                <!-- end search -->

                            </div>
                        </div>
                    </div>
                    <!-- end main title -->

                    <!-- series -->
                    <div class="col-12">
                        <div class="main__table-wrap">
                            <?php
                            $limit = 20;
                            $page = isset($_GET['page']) ? $_GET['page'] : 1;
                            $offset = ($page - 1) * $limit;

                            $query = "SELECT * FROM tula_series";
                            if (!empty($search_query)) {
                                $query .= " WHERE serie_title LIKE '%" . $search_query . "%'";
                            }
                            $query .= " ORDER BY created_at DESC LIMIT $limit OFFSET $offset";

                            echo '<table class="main__table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>TITLE</th>
                                            <th>SERIES TYPE</th>
                                            <th>RELEASE</th>
                                            <th>TRANSLATOR</th>
                                            <th>ACTIONS</th>
                                            <th>CREATION DATE</th>
                                        </tr>
                                    </thead>
                                    <tbody>';

                            if ($result = $link->query($query)) {
                                while ($row = $result->fetch_assoc()) {
                                    $serie_id = $row["serie_id"];
                                    $serie_cover = $row["serie_cover"];
                                    $serie_title = $row["serie_title"];
                                    $series_type = $row["series_type"];
                                    $serie_desc = $row["serie_desc"];
                                    $serie_dob = $row["serie_dob"];
                                    $serie_vj = $row["serie_vj"];
                                    $created_at = $row["created_at"];

                                    echo '<tr>
                                            <td>
                                                <div class="main__table-text">' . $serie_id . '</div>
                                            </td>
                                            <td>
                                                <div class="main__user">
                                                    <div class="main__avatar">
                                                        <img src="' . $serie_cover . '" alt="Cover">
                                                    </div>
                                                    <div class="main__meta">
                                                        <h3>' . $serie_title . '</h3>
                                                        <span>Translated by ' . $serie_vj . '</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="main__table-text">' . $series_type . '</div>
                                            </td>
                                            <td>
                                                <div class="main__table-text">' . $serie_dob . '</div>
                                            </td>
                                            <td>
                                                <div class="main__table-text">' . $serie_vj . '</div>
                                            </td>
                                            <td>
                                                <div class="main__table-btns">
                                                    <a href="edit-series.php?s=' . $serie_id . '" class="main__table-btn main__table-btn--edit">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                            <path d="M22,7.24a1,1,0,0,0-.29-.71L17.47,2.29A1,1,0,0,0,16.76,2a1,1,0,0,0-.71.29L13.22,5.12h0L2.29,16.05a1,1,0,0,0-.29.71V21a1,1,0,0,0,1,1H7.24A1,1,0,0,0,8,21.71L18.87,10.78h0L21.71,8a1.19,1.19,0,0,0,.22-.33,1,1,0,0,0,0-.24.7.7,0,0,0,0-.14ZM6.83,20H4V17.17l9.93-9.93,2.83,2.83ZM18.17,8.66,15.34,5.83l1.42-1.41,2.82,2.82Z"/>
                                                        </svg>
                                                    </a>
                                                    <a href="#modal-delete" class="main__table-btn main__table-btn--delete open-modal">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                            <path d="M10,18a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,10,18ZM20,6H16V5a3,3,0,0,0-3-3H11A3,3,0,0,0,8,5V6H4A1,1,0,0,0,4,8H5V19a3,3,0,0,0,3,3h8a3,3,0,0,0,3-3V8h1a1,1,0,0,0,0-2ZM10,5a1,1,0,0,1,1-1h2a1,1,0,0,1,1,1V6H10Zm7,14a1,1,0,0,1-1,1H8a1,1,0,0,1-1-1V8H17Zm-3-1a1,1,0,0,0,1-1V11a1,1,0,0,0-2,0v6A1,1,0,0,0,14,18Z"/>
                                                        </svg>
                                                    </a>
                                                </div>
                                            </td>
                                            <td>
                                                <div class="main__table-text">' . $created_at . '</div>
                                            </td>
                                        </tr>';
                                }
                                $result->free();
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- end series -->


        <!-- paginator -->
        <div class="col-12">
            <div class="paginator">
                <?php
                $sql = "SELECT COUNT(*) AS total FROM tula_series";
                if (!empty($search_query)) {
                    $sql .= " WHERE serie_title LIKE '%" . $search_query . "%'";
                }

                if ($result = $link->query($sql)) {
                    $row = $result->fetch_assoc();
                    $total_records = $row['total'];
                    $result->free();
                }

                $total_pages = ceil($total_records / $limit);
                ?>

                <span class="paginator__pages"><?php echo $page; ?> from <?php echo $total_pages; ?></span>

                <ul class="paginator__paginator">
                    <?php if ($page > 1) : ?>
                        <li>
                            <a href="?page=<?php echo ($page - 1); ?>&qr=<?php echo htmlspecialchars($search_query); ?>">
                                <svg width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.75 5.36475L13.1992 5.36475" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M5.771 10.1271L0.749878 5.36496L5.771 0.602051" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </a>
                        </li>
                    <?php endif; ?>

                    <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                        <li <?php echo ($page == $i) ? 'class="active"' : ''; ?>>
                            <a href="?page=<?php echo $i; ?>&qr=<?php echo htmlspecialchars($search_query); ?>"><?php echo $i; ?></a>
                        </li>
                    <?php endfor; ?>

                    <?php if ($page < $total_pages) : ?>
                        <li>
                            <a href="?page=<?php echo ($page + 1); ?>&qr=<?php echo htmlspecialchars($search_query); ?>">
                                <svg width="14" height="11" viewBox="0 0 14 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M13.1992 5.3645L0.75 5.3645" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8.17822 0.602051L13.1993 5.36417L8.17822 10.1271" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
        <!-- end paginator -->
    </div>
</div>
</main>
<!-- end main content -->

<!-- modal delete -->
<div id="modal-delete" class="zoom-anim-dialog mfp-hide modal">
    <h6 class="modal__title">Item delete</h6>

    <p class="modal__text">Are you sure to permanently delete this item?</p>

    <div class="modal__btns">
        <a href="#" class="modal__btn modal__btn--apply">Delete</a>
        <button class="modal__btn modal__btn--dismiss" type="button">Dismiss</button>
    </div>
</div>
<!-- end modal delete -->

<!-- JS -->
<script src="js/jquery-3.5.1.min.js"></script>
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/jquery.magnific-popup.min.js"></script>
<script src="js/smooth-scrollbar.js"></script>
<script src="js/select2.min.js"></script>
<script src="js/admin.js"></script>
</body>

</html>
