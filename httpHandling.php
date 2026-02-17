<?php
session_start();
// session_unset();

// Request wrapper class
class HttpRequest
{
    private $get;
    private $post;
    private $server;

    public function __construct()
    {
        $this->get = $_GET;
        $this->post = $_POST;
        $this->server = $_SERVER;
    }

    public function get($key, $default = null): mixed
    {
        return $this->get[$key] ?? $default;
    }

    public function post($key, $default = null): mixed
    {
        return $this->post[$key] ?? $default;
    }


    public function method(): mixed
    {
        return $this->server['REQUEST_METHOD'];
    }

    public function isPost(): bool
    {
        return $this->method() === 'POST';
    }

    public function isGet(): bool
    {
        return $this->method() === 'GET';
    }
}

$request = new HttpRequest();


// Visit counter
$_SESSION['visit_count'] = ++$_SESSION['visit_count'] ?? 1;


// Cookie handling
if ($request->isPost() && $request->post('action') === 'set_cookie') {
    setcookie('test_cookie', $request->post('cookie_value'), time() + 3600, '/');
} elseif ($request->isPost() && $request->post('action') === 'clear_cookie') {
    setcookie('test_cookie', '', time() - 3600, '/');
}

// Session handling
if ($request->isPost() && $request->post('action') === 'set_session') {
    $_SESSION['test_session'] = $request->post('session_value');
} elseif ($request->isPost() && $request->post('action') === 'clear_session') {
    unset($_SESSION['test_session']);
}

?>

<!doctype html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>HTTP 3.1</title>
</head>

<body>
    <div class="container mt-5">
        <h1>Демонстрація обробки HTTP-запитів</h1>

        <!-- Visit counter -->
        <div class="alert alert-primary">
            <strong>Visit Count:</strong> <?= $_SESSION['visit_count'] ?>
        </div>

        <!-- GET -->
        <div class="card mb-3">
            <div class="card-header">GET</div>
            <div class="card-body">
                <form method="get">
                    <input type="text" name="get_param" class="form-control mb-2" placeholder="GET parameter">
                    <button type="submit" class="btn btn-primary">Submit GET</button>
                </form>
            </div>
            <?php if ($request->get('get_param')): ?>
                <div class="card-footer bg-success">
                    <div class="text-white mt-2">GET value: <?= htmlspecialchars($request->get('get_param')) ?></div>
                </div>
            <?php endif; ?>
        </div>

        <!-- POST -->
        <div class="card mb-3">
            <div class="card-header">POST Request</div>
            <div class="card-body">
                <form method="post">
                    <input type="text" name="post_param" class="form-control mb-2" placeholder="POST parameter">
                    <button type="submit" class="btn btn-primary">Submit POST</button>
                </form>
            </div>
            <?php if ($request->isPost() && $request->post('post_param')): ?>
                <div class="card-footer bg-success">
                    <div class="text-white mt-2">POST value: <?= htmlspecialchars($request->post('post_param')) ?></div>
                </div>
            <?php endif; ?>
        </div>


        <!-- Cookies -->
        <div class="card mb-3">
            <div class="card-header">Cookies</div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="action" value="set_cookie">
                    <input type="text" name="cookie_value" class="form-control mb-2" placeholder="Cookie value">
                    <button type="submit" class="btn btn-success">Set Cookie</button>
                </form>
                <form method="post">
                    <input type="hidden" name="action" value="clear_cookie">
                    <button type="submit" class="btn btn-warning mt-2">Clear Cookie</button>
                </form>
                <div class="mt-2">
                    <strong>Current Cookie:</strong>
                    <?= htmlspecialchars($_COOKIE['test_cookie'] ?? 'Not set') ?>
                </div>
            </div>
        </div>

        <!-- Sessions -->
        <div class="card mb-3">
            <div class="card-header">Sessions</div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="action" value="set_session">
                    <input type="text" name="session_value" class="form-control mb-2" placeholder="Session value">
                    <button type="submit" class="btn btn-success">Set Session</button>
                </form>
                <form method="post">
                    <input type="hidden" name="action" value="clear_session">
                    <button type="submit" class="btn btn-warning mt-2">Clear Session</button>
                </form>
                <div class="mt-2">
                    <strong>Current Session:</strong>
                    <?= htmlspecialchars($_SESSION['test_session'] ?? 'Not set') ?>
                </div>
            </div>
        </div>

        <!-- All super arrays -->
        <div class="card mt-3">
            <div class="card-header bg-secondary text-white">All Super Arrays</div>
            <div class="card-body">
                <ul class="nav nav-tabs" id="debugTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" data-bs-toggle="tab" href="#get">$_GET</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#post">$_POST</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#request">$_REQUEST</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#cookie">$_COOKIE</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" data-bs-toggle="tab" href="#session">$_SESSION</a>
                    </li>
                </ul>

                <div class="tab-content mt-3">
                    <div class="tab-pane active" id="get">
                        <pre><?php print_r($_GET); ?></pre>
                    </div>
                    <div class="tab-pane" id="post">
                        <pre><?php print_r($_POST); ?></pre>
                    </div>
                    <div class="tab-pane" id="request">
                        <pre><?php print_r($_REQUEST); ?></pre>
                    </div>
                    <div class="tab-pane" id="cookie">
                        <pre><?php print_r($_COOKIE); ?></pre>
                    </div>
                    <div class="tab-pane" id="session">
                        <pre><?php print_r($_SESSION); ?></pre>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>