<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý người dùng</h2>
    <a href="index.php?page=user&action=create" class="btn btn-primary">+ Thêm người dùng</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<?php if (($_GET["mess"] ?? "") === "deleted"): ?>
    <div class="alert alert-success">Xóa người dùng thành công.</div>
<?php elseif (($_GET["mess"] ?? "") === "delete_failed"): ?>
    <div class="alert alert-danger">Không thể xóa người dùng.</div>
<?php endif; ?>

<table class="table table-bordered table-hover">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Họ tên</th>
            <th>Username</th>
            <th>Email</th>
            <th>Vai trò</th>
            <th>Trạng thái</th>
            <th width="140">Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= $u->id ?></td>
                <td><?= htmlspecialchars($u->fullname) ?></td>
                <td><?= htmlspecialchars($u->username) ?></td>
                <td><?= htmlspecialchars($u->email) ?></td>
                <td><?= htmlspecialchars($u->role) ?></td>
                <td><?= $u->status == 1 ? "Hoạt động" : "Bị khóa" ?></td>
                <td>
                    <a href="index.php?page=user&action=edit&id=<?= $u->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <form method="POST" action="index.php?page=user&action=delete" class="d-inline" onsubmit="return confirm('Bạn có muốn xóa người dùng này?')">
                        <input type="hidden" name="id" value="<?= $u->id ?>">
                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
