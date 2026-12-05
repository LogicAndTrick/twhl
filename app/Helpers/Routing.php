<?php

namespace App\Helpers;

use ErrorException;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;
use Illuminate\Routing\Router;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;

/**
 * Class Routing
 * Because Laravel devs decided this useful thing isn't useful...
 * @package App\Helpers
 *
 * @phpstan-type MethodDataParam array{index: int, name: string, optional: bool, type: string|null}
 * @phpstan-type MethodData array{
 *     name: string,
 *     verb: string,
 *     plain: string,
 *     uri: string,
 *     prefix: string,
 *     method: string,
 *     parameters: list<MethodDataParam>,
 *     typed: bool,
 *     routeName?: string|null
 * }
 */
class Routing
{
    /*
     * Borrowed from: Illuminate\Routing\Router @5.2
     */

    /**
     * @param array<string, string> $controllers
     */
    public static function controllers(array $controllers): void
    {
        foreach ($controllers as $uri => $controller) {
            Routing::controller($uri, $controller);
        }
    }

    /**
     * @param string $uri
     * @param string $controller
     * @param list<string> $names
     */
    public static function controller(string $uri, string $controller, array $names = []): void
    {
        /**
         * @var Router
         */
        $router = app('router');

        $prepended = $controller;

        // First, we will check to see if a controller prefix has been registered in
        // the route group. If it has, we will need to prefix it before trying to
        // reflect into the class instance and pull out the method for routing.
        if ($router->hasGroupStack()) {
            $prepended = Routing::prependGroupUses($router, $controller);
        }

        $routable = Routing::getRoutable($prepended, $uri);

        // When a controller is routed using this method, we use Reflection to parse
        // out all of the routable methods for the controller, then register each
        // route explicitly for the developers, so reverse routing is possible.
        foreach ($routable as $method => $routes) {
            foreach ($routes as $route) {
                Routing::registerInspected($router, $route, $controller, $method, $names);
            }
        }
    }

    /**
     * Prepend the last group uses onto the use clause.
     */
    protected static function prependGroupUses(Router $router, string $uses): string
    {
        $groupStack = $router->getGroupStack();
        $group = end($groupStack);
        return isset($group['namespace']) && strpos($uses, '\\') !== 0 ? $group['namespace'] . '\\' . $uses : $uses;
    }

    /**
     * Register the controller method with the router
     * @param Router $router
     * @param MethodData $route
     * @param string $controller
     * @param string $method
     * @param list<string> $names
     */
    private static function registerInspected(Router $router, array $route, string $controller, string $method, array &$names): void
    {
        $action = ['uses' => $controller . '@' . $method];

        // If a given controller method has been named, we will assign the name to the
        // controller action array, which provides for a short-cut to method naming
        // so you don't have to define an individual route for these controllers.
        $action['as'] = Arr::get($names, $method);

        /** @var \Illuminate\Routing\Route */
        $rt = $router->{$route['verb']}($route['uri'], $action);
        if ($route['typed']) {
            foreach ($route['parameters'] as $par) {
                Routing::bindParameter($rt, $par);
            }
        }
        if (isset($route['routeName']) && $route['routeName']) {
            $rt->name($route['routeName']);
        }
    }

    /*
     * Borrowed from: Illuminate\Routing\ControllerInspector @5.2
     */

    /**
     * An array of HTTP verbs.
     *
     * @var list<string>
     */
    private static $verbs = [
        'any',
        'get',
        'post',
        'put',
        'patch',
        'delete',
        'head',
        'options',
    ];

    /**
     * Get the routable methods for a controller.
     *
     * @param string $controller
     * @param string $prefix
     * @return array<string, list<MethodData>>
     */
    private static function getRoutable(string $controller, string $prefix): array
    {
        $routable = [];

        if (!class_exists($controller)) throw new ErrorException("Controller class {$controller} does not exist.");

        $reflection = new ReflectionClass($controller);

        $methods = $reflection->getMethods(ReflectionMethod::IS_PUBLIC);

        $typed = count($reflection->getAttributes(TypedRouting::class)) > 0;
        if (!$typed) throw new ErrorException("Controller class {$controller} is not using typed routing!");

        /** @var \App\Http\Controllers\Controller */
        $instance = $reflection->newInstance();

        // To get the routable methods, we will simply spin through all methods on the
        // controller instance checking to see if it belongs to the given class and
        // is a publicly routable method. If so, we will add it to this listings.
        foreach ($methods as $method) {
            if (Routing::isRoutable($method)) {
                $data = Routing::getMethodData($reflection, $method, $prefix);

                $routable[$method->name][] = $data;

                if (!$instance->hasPermissionDefined($method->name)) {
                    throw new ErrorException("Controller method {$controller} @ {$method->name} has no permissions defined.");
                }

                // If the routable method is an index method, we will create a special index
                // route which is simply the prefix and the verb and does not contain any
                // the wildcard place-holders that each "typical" routes would contain.
                if ($data['plain'] == $prefix . '/index') {
                    $routable[$method->name][] = Routing::getIndexData($data, $prefix);
                }
            }
        }

        return $routable;
    }

    /**
     * Determine if the given controller method is routable.
     *
     * @param ReflectionMethod  $method
     * @return bool
     */
    private static function isRoutable(ReflectionMethod $method): bool
    {
        if ($method->class == 'Illuminate\Routing\Controller') {
            return false;
        }

        return Str::startsWith($method->name, Routing::$verbs);
    }

    /**
     * Get the method data for a given method.
     *
     * @param ReflectionClass<object> $class
     * @param ReflectionMethod $method
     * @param string $prefix
     * @return MethodData
     */
    private static function getMethodData(ReflectionClass $class, ReflectionMethod $method, string $prefix): array
    {
        /** @var list<MethodDataParam> $params */
        $params = collect($method->getParameters())
            ->filter(Routing::isBindableParameter(...))
            ->map(function (ReflectionParameter $value) {
                $type = $value->getType();
                if (!$type instanceof ReflectionNamedType) {
                    throw new \Exception('Invalid type for bindable parameter');
                }
                return [
                    'index' => $value->getPosition(),
                    'name' => $value->getName(),
                    'optional' => $value->isOptional(),
                    'type' => $type->getName(),
                ];
            })
            ->toArray();

        $typed = count($class->getAttributes(TypedRouting::class)) > 0;
        $routeNameAttrs = $method->getAttributes(RouteName::class);
        $routeName = count($routeNameAttrs) > 0 ? $routeNameAttrs[0]->newInstance()->name : null;
        $name = $method->name;
        $verb = Routing::getVerb($name);
        $plain = Routing::getPlainUri($name, $prefix);
        $uri = $typed ? Routing::addUriParameters($plain, $params) : Routing::addUriWildcards($plain);
        return [
            'name' => $name,
            'verb' => $verb,
            'plain' => $plain,
            'uri' => $uri,
            'prefix' => $prefix,
            'method' => $method,
            'parameters' => $params,
            'typed' => $typed,
            'routeName' => $routeName,
        ];
    }

    /**
     * Check if a parameter is bindable to the route (i.e. must be a primitive)
     */
    private static function isBindableParameter(ReflectionParameter $param): bool
    {
        $type = $param->getType();
        if (!$type instanceof ReflectionNamedType) return false;

        $type_name = $type->getName();
        return $type_name == 'int' || $type_name == 'string' || $type_name == 'mixed';
    }

    /**
     * Get the routable data for an index method.
     *
     * @param MethodData $data
     * @param string $prefix
     * @return MethodData
     */
    private static function getIndexData($data, $prefix): array
    {
        return [
            'name' => 'index',
            'verb' => $data['verb'],
            'plain' => $prefix,
            'uri' => $prefix,
            'prefix' => $prefix,
            'method' => $data['verb'] . 'Index',
            'parameters' => [],
            'typed' => false
        ];
    }

    /**
     * Extract the verb from a controller action.
     *
     * @param  string  $name
     * @return string
     */
    private static function getVerb($name): string
    {
        return head(explode('_', Str::snake($name)));
    }

    /**
     * Determine the URI from the given method name.
     *
     * @param  string  $name
     * @param  string  $prefix
     * @return string
     */
    private static function getPlainUri($name, $prefix): string
    {
        return $prefix . '/' . implode('-', array_slice(explode('_', Str::snake($name)), 1));
    }

    /**
     * Add wildcards to the given URI.
     */
    private static function addUriWildcards(string $uri): string
    {
        return $uri . '/{one?}/{two?}/{three?}/{four?}/{five?}';
    }

    /**
     * Add typed parameters to the URI
     * @param string $uri
     * @param MethodDataParam[] $params
     */
    private static function addUriParameters(string $uri, array $params): string
    {
        $ret = $uri;
        foreach ($params as $par) {
            $ret .= '/{' . $par['name'] . ($par['optional'] ? '?' : '') . '}';
        }
        return $ret;
    }

    /**
     * @param \Illuminate\Routing\Route $route
     * @param MethodDataParam $par
     */
    private static function bindParameter(\Illuminate\Routing\Route $route, array $par): void
    {
        $name = $par['name'];
        $type = $par['type'];
        switch ($type) {
            case 'int':
                $route->whereNumber($name);
                break;
            case 'string':
            case 'mixed':
                // allow anything
                break;
            default:
                throw new ErrorException("Unsupported typed parameter: {$type}");
        }
    }
}
