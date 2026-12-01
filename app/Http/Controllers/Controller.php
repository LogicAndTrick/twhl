<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Response;

abstract class Controller extends BaseController
{
    use ValidatesRequests;

    /**
     * @var array<string, list<string>>
     */
    private array $defined_permissions = [];

    public function hasPermissionDefined(string $action): bool
    {
        return isset($this->defined_permissions[$action])
            && count($this->defined_permissions[$action]) > 0;
    }

    /**
     * @param string|list<string> $action
     */
    protected function anonymous(string|array $action): void
    {
        if (!is_array($action)) $action = [$action];
        foreach ($action as $a) {
            $act = strtoupper(substr($a, 0, 1)) . substr($a, 1);

            if (!isset($this->defined_permissions["get$act"])) $this->defined_permissions["get$act"] = [];
            if (!isset($this->defined_permissions["post$act"])) $this->defined_permissions["post$act"] = [];
            $this->defined_permissions["get$act"][] = '*';
            $this->defined_permissions["post$act"][] = '*';
        }
    }

    /**
     * @param string|list<string> $action
     * @param string|bool $permission
     */
    protected function permission(string|array $action, string|bool $permission): void
    {
        $per = $permission === true ? 'LoggedIn' : $permission;

        $actions = [];

        if (!is_array($action)) $action = [$action];
        foreach ($action as $a) {
            $act = strtoupper(substr($a, 0, 1)) . substr($a, 1);
            $actions[] = $a;
            $actions[] = "get$act";
            $actions[] = "post$act";

            if (!isset($this->defined_permissions["get$act"])) $this->defined_permissions["get$act"] = [];
            if (!isset($this->defined_permissions["post$act"])) $this->defined_permissions["post$act"] = [];
            $this->defined_permissions["get$act"][] = $permission;
            $this->defined_permissions["post$act"][] = $permission;
        }

        $this->middleware('permission:' . $per, ['only' => $actions]);
    }

    protected function missingMethod(mixed $parameters = []): \Symfony\Component\HttpFoundation\Response
    {
        abort(404);
    }
}
