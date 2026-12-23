<h2 class="mb-3">Tổng quan</h2>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body">
                <div class="text-muted small">Sản phẩm</div>
                <h3><?= (int)$stats["products"] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body">
                <div class="text-muted small">Danh mục</div>
                <h3><?= (int)$stats["categories"] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body">
                <div class="text-muted small">Đơn hàng</div>
                <h3><?= (int)$stats["orders"] ?></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body">
                <div class="text-muted small">Doanh thu</div>
                <h4 class="text-danger"><?= number_format((float)$stats["revenue"], 0, ",", ".") ?> đ</h4>
            </div>
        </div>
    </div>
</div>
