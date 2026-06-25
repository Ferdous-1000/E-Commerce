<?php
/*
 * Products Controller
 * Coordinates the public marketplace shop grid, filters, and product details views
 */
class ProductsController extends Controller {
    private $productModel;

    public function __construct() {
        // Instantiate the product data model layer
        $this->productModel = $this->model('ProductModel');
    }

    // Default Catalog Listing: /products/index
    public function index() {
        // 1. Sanitize input variables to prevent injection anomalies
        $search = isset($_GET['search']) ? trim(filter_input(INPUT_GET, 'search', FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : '';
        $category = isset($_GET['category']) ? trim(filter_input(INPUT_GET, 'category', FILTER_SANITIZE_FULL_SPECIAL_CHARS)) : '';
        
        // 2. Pagination Math Configuration (Feature 1)
        $limit = 6; // Display exactly 6 items per catalog page frame
        $page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
        if ($page < 1) $page = 1;
        $offset = ($page - 1) * $limit;

        // 3. Query the data records from database via the model
        $products = $this->productModel->getProductsPaginated($offset, $limit, $search, $category);
        $totalItems = $this->productModel->getTotalProductsCount($search, $category);
        $totalPages = ceil($totalItems / $limit);

        // 4. Gather system category records to load into sidebar filters
        $categories = $this->productModel->getCategories();

        // 5. Pack variables securely into the data transit array
        $data = [
            'title' => 'Browse Marketplace Catalog',
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'current_category' => $category,
            'current_page' => $page,
            'total_pages' => $totalPages
        ];

        // 6. Deliver the tracking array package to the view template layout
        $this->view('products/index', $data);
    }

    // Single Detailed Product Specification View: /products/show/slug-name
    public function show($slug = null) {
        if (empty($slug)) {
            header('location: ' . URLROOT . '/products/index');
            exit();
        }

        // Sanitize incoming URL text variables
        $cleanSlug = filter_var($slug, FILTER_SANITIZE_FULL_SPECIAL_CHARS);
        
        // Fetch detailed data map matching this unique product reference
        $product = $this->productModel->getProductBySlug($cleanSlug);

        if (!$product) {
            // Render 404 error if path token maps to zero items
            $this->view('errors/404');
            return;
        }

        $data = [
            'title' => $product->name,
            'product' => $product
        ];

        $this->view('products/show', $data);
    }
}