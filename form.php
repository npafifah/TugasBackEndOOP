<?php
class Form {
    private $action;
    private $method;
    private $form_code;

    public function __construct($action, $method) {
        $this->action = $action;
        $this->method = $method;
        $this->form_code = "<form action='$action' method='$method'>";
    }

    public function inputText($name, $label) {
        $this->form_code .= "<label>$label:</label><br>
                             <input type='text' name='$name' required><br><br>";
    }

    public function inputPassword($name, $label) {
        $this->form_code .= "<label>$label:</label><br>
                             <input type='password' name='$name' required><br><br>";
    }

    public function inputNumber($name, $label) {
        $this->form_code .= "<label>$label:</label><br>
                             <input type='number' step='0.01' name='$name' required><br><br>";
    }

    public function inputRadio($name, $label, $options = []) {
        $this->form_code .= "<label>$label:</label><br>";
        foreach ($options as $value => $text) {
            $this->form_code .= "<input type='radio' name='$name' value='$value' required> $text<br>";
        }
        $this->form_code .= "<br>";
    }

    public function inputCheckbox($name, $label, $options = []) {
        $this->form_code .= "<label>$label:</label><br>";
        foreach ($options as $value => $text) {
            $this->form_code .= "<input type='checkbox' name='{$name}[]' value='$value'> $text<br>";
        }
        $this->form_code .= "<br>";
    }

    public function inputSelect($name, $label, $options = []) {
        $this->form_code .= "<label>$label:</label><br><select name='$name' required>";
        foreach ($options as $value => $text) {
            $this->form_code .= "<option value='$value'>$text</option>";
        }
        $this->form_code .= "</select><br><br>";
    }

    public function inputTextarea($name, $label) {
        $this->form_code .= "<label>$label:</label><br>
                             <textarea name='$name' rows='4' cols='30'></textarea><br><br>";
    }

    public function submitButton($label) {
        $this->form_code .= "<input type='submit' value='$label'>";
    }

    public function display() {
        return $this->form_code . "</form>";
    }
}
?>
