<?php
  include_once("templates/header.php");

if(isset($_GET['id'])) {
    $postId = $_GET['id'];
    $currentPost;

    foreach($posts as $post) {
        if($post['id'] == $postId) {
            $currentPost = $post;
        }
    }
}

?>
<main id="post-container">
    <div class="content-container">
         <h1 id= "main-title"><?= $currentPost['title'] ?></h1>
         <p id="post-description"><?= $currentPost['description'] ?></p>
         <div class="img-container">
            <img src="<?= $BASE_URL ?>/img/<?= $currentPost['img'] ?>" alt="<?= $currentPost
            ['title'] ?>">
    </div>
    <p class="post-content">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum exercitationem veniam in? Voluptate nihil possimus quam, aliquam ex eius quos soluta in deserunt sit esse molestias sed quis delectus qui!
    Rerum et consectetur quo? Expedita necessitatibus esse, dolorem, rerum aliquid laudantium animi quidem praesentium sunt ratione beatae non assumenda atque laborum aperiam consequatur fugit ea quaerat temporibus, minus ex iusto.
    Fugit, corrupti maxime quos suscipit sed, adipisci soluta optio officia, cum cupiditate expedita? Architecto provident ea ab labore saepe. Inventore dolores veniam iste esse aliquam ratione, eveniet fuga eligendi commodi!
    Error vitae recusandae ipsa non? Labore deleniti nisi quas cupiditate ullam sequi exercitationem, recusandae provident neque earum! Facere, architecto porro maxime tempore unde illum consequatur eligendi vel voluptatum aliquid dolores.
    Iste incidunt eius odio. Reprehenderit tempore hic, provident aut quaerat alias voluptas aspernatur dolores voluptatibus? Molestiae adipisci maxime alias fugiat quo obcaecati a atque, voluptatum expedita sunt esse similique deleniti.
    </p>
    <p class="post-content">Lorem ipsum dolor sit amet consectetur adipisicing elit. Laborum exercitationem veniam in? Voluptate nihil possimus quam, aliquam ex eius quos soluta in deserunt sit esse molestias sed quis delectus qui!
    Rerum et consectetur quo? Expedita necessitatibus esse, dolorem, rerum aliquid laudantium animi quidem praesentium sunt ratione beatae non assumenda atque laborum aperiam consequatur fugit ea quaerat temporibus, minus ex iusto.
    Fugit, corrupti maxime quos suscipit sed, adipisci soluta optio officia, cum cupiditate expedita? Architecto provident ea ab labore saepe. Inventore dolores veniam iste esse aliquam ratione, eveniet fuga eligendi commodi!
    Error vitae recusandae ipsa non? Labore deleniti nisi quas cupiditate ullam sequi exercitationem, recusandae provident neque earum! Facere, architecto porro maxime tempore unde illum consequatur eligendi vel voluptatum aliquid dolores.
    Iste incidunt eius odio. Reprehenderit tempore hic, provident aut quaerat alias voluptas aspernatur dolores voluptatibus? Molestiae adipisci maxime alias fugiat quo obcaecati a atque, voluptatum expedita sunt esse similique deleniti.</p>
    </div>
  <aside id="nav-container">
    <h3 id="tags-title">Tags</h3>
     <ul id="tags-list">
      <?php foreach($currentPost['tags'] as $tag): ?>
        <li><a href="#"><?= $tag ?></a></li>
        <?php endforeach; ?>
      </ul>
      <h3 id="categories-title">Categorias</h3>
      <ul id="categories-list">
        <?php foreach($categories as $category): ?>
        <li><a href="#"><?= $category ?></a></li>
        <?php endforeach; ?>
      </ul>
    </main>
  </aside>
<?php
  include_once("templates/footer.php")

?>