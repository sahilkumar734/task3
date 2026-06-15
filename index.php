<?php
include 'config.php';

$search = "";

$where = "";

if(isset($_GET['search']) && $_GET['search'] != "")
{
    $search = $_GET['search'];

    $where =
    "WHERE title LIKE '%$search%'
    OR content LIKE '%$search%'";
}

$limit = 5;

$page =
isset($_GET['page'])
? $_GET['page']
: 1;

$offset =
($page - 1) * $limit;

$countQuery =
"SELECT COUNT(*) as total
FROM posts
$where";

$countResult =
mysqli_query($conn,$countQuery);

$totalRows =
mysqli_fetch_assoc($countResult)['total'];

$totalPages =
ceil($totalRows/$limit);

$query =
"SELECT *
FROM posts
$where
ORDER BY id DESC
LIMIT $offset,$limit";

$result =
mysqli_query($conn,$query);
?>

<!DOCTYPE html>
<html>
<head>

<title>Blog Project</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="container mt-5">

<h1>Posts List</h1>

<form method="GET" class="row mb-4">

<div class="col-md-10">

<input
type="text"
name="search"
class="form-control"
placeholder="Search Posts..."
value="<?php echo $search; ?>">

</div>

<div class="col-md-2">

<button class="btn btn-primary w-100">
Search
</button>

</div>

</form>

<?php

while($row =
mysqli_fetch_assoc($result))
{
?>

<div class="card mb-3">

<div class="card-body">

<h4>
<?php echo $row['title']; ?>
</h4>

<p>
<?php echo $row['content']; ?>
</p>

</div>

</div>

<?php
}
?>

<nav>

<ul class="pagination">

<?php
for($i=1;$i<=$totalPages;$i++)
{
?>

<li class="page-item <?php if($page==$i) echo 'active'; ?>">

<a class="page-link"
href="?search=<?php echo $search; ?>&page=<?php echo $i; ?>">

<?php echo $i; ?>

</a>

</li>

<?php
}
?>

</ul>

</nav>

</div>

</body>
</html>