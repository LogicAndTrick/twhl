<?php

namespace App\View\Components\Input;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\MessageBag;
use Illuminate\View\Component;

abstract class Field extends Component
{
    private static int $nextId = 1;

    public string $id;
    /** @var list<string> */
    public array $validationNames;
    protected MessageBag $errors;
    protected mixed $defaultValue;

    public bool $hasErrors {
        get {
            foreach ($this->validationNames as $v) {
                if ($this->errors->has($v)) return true;
            }
            return false;
        }
    }

    /**
     * @var array<string> $errorMessages
     */
    public array $errorMessages {
        get {
            $messages = [];
            foreach ($this->validationNames as $v) {
                /** @var array<string> */
                $errs = $this->errors->get($v);
                $messages = array_merge($messages, $errs);
            }
            return $messages;
        }
    }

    public mixed $value {
        get => $this->getValue();
    }

    public function __construct(
        protected Request $request,
        public string $name,
        public string|null $fieldName = null,
        public string|null $label = null,
        mixed $value = null
    ) {
        $this->id = 'field_' . $name . '_' . self::$nextId++;
        $this->validationNames = [ str_replace('[]', '', $name) ];
        if ($fieldName) $this->validationNames[] = str_replace('[]', '', $fieldName);
        $this->errors = $this->request->session()->get('errors')?->getBag('default') ?: new MessageBag();
        $this->defaultValue = $value;
    }

    /**
     * Set to true to ignore the request->old value for this field
     */
    protected bool $ignoreOld = false;

    protected function getValue(): mixed
    {
        $val = null;
        $req_name = str_replace('[]', '', $this->fieldName ?? $this->name);
        $model_name = str_replace('[]', '', $this->name);

        if (!$this->ignoreOld && $this->request->old($req_name)) $val = $this->request->old($req_name);
        else if ($this->defaultValue instanceof Model) $val = $this->defaultValue->{$model_name};
        else $val = $this->defaultValue;

        if ($val instanceof Collection) {
            $val = $val->map(function ($x) {
                return $x->getKey();
            })->toArray();
        }

        return $val;
    }
}
