<?php 
class Controller {

    protected function render(string $view, array $data = []): void{
        extract($data);
        include __DIR__ . "/../app/views/$view.php";
    }

     protected function render_html(string $view): void{
        include __DIR__ . "/../app/views/$view.html";
    }
}
?>