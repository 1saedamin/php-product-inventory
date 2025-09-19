<?php
session_start();

$products = [
    ["id" => 1, "name" => "فول", "description" => "هارفست", "price" => 3, "category" => "طعام"],
    ["id" => 2, "name" => "صابون", "description" => "هواي", "price" => 10, "category" => "منظفات"]
];

$errors = [];
$submittedData = [
    "name" => "",
    "description" => "",
    "price" => "",
    "category" => ""
];
$successMessage = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $submittedData['name'] = trim($_POST['name'] ?? "");
    $submittedData['description'] = trim($_POST['description'] ?? "");
    $submittedData['price'] = trim($_POST['price'] ?? "");
    $submittedData['category'] = trim($_POST['category'] ?? "");

    if (empty($submittedData['name'])) {
        $errors['name'] = "اسم المنتج مطلوب.";
    }

    if (empty($submittedData['description'])) {
        $errors['description'] = "الوصف مطلوب.";
    }

    if (empty($submittedData['price'])) {
        $errors['price'] = "السعر مطلوب.";
    } elseif (!is_numeric($submittedData['price']) || $submittedData['price'] <= 0) {
        $errors['price'] = "يجب أن يكون السعر رقمًا موجبًا.";
    }

    if (empty($submittedData['category'])) {
        $errors['category'] = "التصنيف مطلوب.";
    }

    if (empty($errors)) {
        $newId = end($products)['id'] + 1;
        $products[] = [
            "id" => $newId,
            "name" => htmlspecialchars($submittedData['name']),
            "description" => htmlspecialchars($submittedData['description']),
            "price" => number_format($submittedData['price'], 2),
            "category" => htmlspecialchars($submittedData['category'])
        ];
        $successMessage = "تمت إضافة المنتج بنجاح";
        $submittedData = ["name" => "", "description" => "", "price" => "", "category" => ""];
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إدارة المنتجات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container my-5">
    <h1 class="text-center mb-4">نظام إدارة المنتجات</h1>

    <?php if (!empty($successMessage)): ?>
        <div class="alert alert-success"><?php echo $successMessage; ?></div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">يرجى تصحيح الأخطاء أدناه.</div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header">قائمة المنتجات</div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                <tr>
                    <th>المعرف</th>
                    <th>الاسم</th>
                    <th>الوصف</th>
                    <th>السعر (ILS)</th>
                    <th>التصنيف</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($products as $product): ?>
                    <tr>
                        <td><?php echo $product['id']; ?></td>
                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                        <td><?php echo htmlspecialchars($product['description']); ?></td>
                        <td><?php echo htmlspecialchars($product['price']); ?></td>
                        <td><?php echo htmlspecialchars($product['category']); ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <div class="card-header">إضافة منتج جديد</div>
        <div class="card-body">
            <form method="post" action="">
                <div class="mb-3">
                    <label class="form-label">اسم المنتج</label>
                    <input type="text" name="name" class="form-control <?php echo isset($errors['name']) ? 'is-invalid' : ''; ?>"
                           value="<?php echo htmlspecialchars($submittedData['name']); ?>">
                    <?php if (isset($errors['name'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['name']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">الوصف</label>
                    <textarea name="description" class="form-control <?php echo isset($errors['description']) ? 'is-invalid' : ''; ?>"><?php echo htmlspecialchars($submittedData['description']); ?></textarea>
                    <?php if (isset($errors['description'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['description']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">السعر</label>
                    <input type="text" name="price" class="form-control <?php echo isset($errors['price']) ? 'is-invalid' : ''; ?>"
                           value="<?php echo htmlspecialchars($submittedData['price']); ?>">
                    <?php if (isset($errors['price'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['price']; ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-3">
                    <label class="form-label">التصنيف</label>
                    <select name="category" class="form-control <?php echo isset($errors['category']) ? 'is-invalid' : ''; ?>">
                        <option value="">اختر التصنيف</option>
                        <option value="منظفات" <?php echo ($submittedData['category'] === 'منظفات') ? 'selected' : ''; ?>>منظفات</option>
                        <option value="ملابس" <?php echo ($submittedData['category'] === 'ملابس') ? 'selected' : ''; ?>>ملابس</option>
                        <option value="طعام" <?php echo ($submittedData['category'] === 'طعام') ? 'selected' : ''; ?>>طعام</option>
                        <option value="اخرى" <?php echo ($submittedData['category'] === 'اخرى') ? 'selected' : ''; ?>>اخرى</option>
                    </select>
                    <?php if (isset($errors['category'])): ?>
                        <div class="invalid-feedback"><?php echo $errors['category']; ?></div>
                    <?php endif; ?>
                </div>

                <button type="submit" class="btn btn-primary">إضافة المنتج</button>
            </form>
        </div>
    </div>
</div>
</body>
</html>
