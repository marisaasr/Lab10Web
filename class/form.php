
<?php

class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);

            echo '<div class="form-group">';
            echo '<label>' . $this->e($field["label"]) . '</label>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="4"></textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '" required>';
                    echo '<option value="">Pilih ' . $this->e($field["label"]) . '</option>';

                    foreach ($field["options"] as $v => $label) {
                        echo '<option value="' . $this->e($v) . '">'
                            . $this->e($label) . '</option>';
                    }

                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        echo '<label class="choice"><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"> '
                            . $this->e($label) . '</label>';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                        echo '<label class="choice"><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"> '
                            . $this->e($label) . '</label>';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '">';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '">';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '">';
            }

            echo '</div>';
        }

        echo '<button type="submit">' . $this->e($this->submit) . '</button>';
        echo '</form>';
    }
}
?>
