<?php

namespace App\Controllers;

use App\Models\ContactModel;

class ContactController
{
    private ContactModel $model;
    private const GROUP_OPTIONS = ['Family', 'Friends', 'Work', 'Other', 'General'];

    public function __construct()
    {
        $this->model = new ContactModel();
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $sort = (string) ($_GET['sort'] ?? 'name');
        $allowed = ['name', 'email', 'phone', 'group_name', 'created_at'];
        if (!in_array($sort, $allowed, true)) {
            $sort = 'name';
        }
        $direction = strtolower((string) ($_GET['dir'] ?? 'asc')) === 'desc' ? 'DESC' : 'ASC';
        $nextDirection = $direction === 'ASC' ? 'desc' : 'asc';

        $this->render('contacts/index', [
            'pageTitle' => 'All Contacts',
            'contacts' => $this->model->all($search, $sort, $direction),
            'totalContacts' => $this->model->countAll(),
            'search' => $search,
            'sort' => $sort,
            'direction' => $direction,
            'nextDirection' => $nextDirection,
        ]);
    }

    public function create(): void
    {
        $this->render('contacts/create', [
            'pageTitle' => 'Add Contact',
            'values' => $this->emptyValues(),
            'errors' => [],
            'GROUP_OPTIONS' => self::GROUP_OPTIONS,
        ]);
    }

    public function store(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/create');
        }

        $values = $this->collectInput();
        $errors = $this->validate($values);
        if ($errors === []) {
            $this->model->create($values);
            $this->setFlash('Contact "' . $values['name'] . '" added successfully!', 'success');
            $this->redirect('/');
        }

        $this->setFlash('The contact was not added. Please check the highlighted fields.', 'error');
        $this->render('contacts/create', [
            'pageTitle' => 'Add Contact',
            'values' => $values,
            'errors' => $errors,
            'GROUP_OPTIONS' => self::GROUP_OPTIONS,
        ]);
    }

    public function edit(?int $id): void
    {
        $contact = $id !== null && $id > 0 ? $this->model->find($id) : null;
        if ($contact === null) {
            $this->render('contacts/not_found', [
                'pageTitle' => 'Contact Not Found',
                'message' => $id === null ? 'A valid contact id is required.' : 'No contact exists with id ' . $id . '.',
            ]);
            return;
        }

        $values = [
            'name' => $contact['name'],
            'email' => $contact['email'],
            'phone' => (string) ($contact['phone'] ?? ''),
            'group_name' => $contact['group_name'],
            'notes' => (string) ($contact['notes'] ?? ''),
        ];
        $this->render('contacts/edit', [
            'pageTitle' => 'Edit Contact',
            'contact' => $contact,
            'id' => $id,
            'values' => $values,
            'errors' => [],
            'GROUP_OPTIONS' => self::GROUP_OPTIONS,
        ]);
    }

    public function update(?int $id): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect($id ? '/edit?id=' . $id : '/');
        }
        $id = $id ?? (int) ($_POST['id'] ?? 0);
        $contact = $id > 0 ? $this->model->find($id) : null;
        if ($contact === null) {
            $this->setFlash('That contact no longer exists.', 'warning');
            $this->redirect('/');
        }

        $values = $this->collectInput();
        $errors = $this->validate($values, $id);
        if ($errors === []) {
            $this->model->update($id, $values);
            $this->setFlash('Contact "' . $values['name'] . '" updated successfully!', 'success');
            $this->redirect('/');
        }

        $this->setFlash('The contact was not updated. Please check the highlighted fields.', 'error');
        $this->render('contacts/edit', [
            'pageTitle' => 'Edit Contact',
            'contact' => $contact,
            'id' => $id,
            'values' => $values,
            'errors' => $errors,
            'GROUP_OPTIONS' => self::GROUP_OPTIONS,
        ]);
    }

    public function delete(?int $id): void
    {
        $id = $id ?? (int) ($_POST['id'] ?? 0);
        $contact = $id > 0 ? $this->model->find($id) : null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if ($contact === null) {
                $this->setFlash('That contact no longer exists. The list has been refreshed.', 'warning');
            } else {
                $this->model->delete($id);
                $this->setFlash('Contact "' . $contact['name'] . '" has been deleted.', 'success');
            }
            $this->redirect('/');
        }

        if ($contact === null) {
            $this->render('contacts/not_found', [
                'pageTitle' => 'Contact Not Found',
                'message' => $id === 0 ? 'A valid contact id is required.' : 'No contact exists with id ' . $id . '.',
            ]);
            return;
        }

        $this->render('contacts/delete', [
            'pageTitle' => 'Delete Contact',
            'contact' => $contact,
            'id' => $id,
        ]);
    }

    public function renderText(string $text): void
    {
        $this->render('text', ['pageTitle' => 'Not Found', 'text' => $text]);
    }

    private function emptyValues(): array
    {
        return [
            'name' => '',
            'email' => '',
            'phone' => '',
            'group_name' => 'General',
            'notes' => '',
        ];
    }

    private function collectInput(): array
    {
        $read = function (string $field): string {
            return trim((string) ($_POST[$field] ?? ''));
        };
        return [
            'name' => $read('name'),
            'email' => $read('email'),
            'phone' => $read('phone'),
            'group_name' => $read('group_name'),
            'notes' => $read('notes'),
        ];
    }

    private function validate(array $values, ?int $ignoreId = null): array
    {
        $errors = [];
        if ($values['name'] === '') {
            $errors['name'] = 'Name is required.';
        } elseif (mb_strlen($values['name']) > 100) {
            $errors['name'] = 'Name must be 100 characters or fewer.';
        }

        if ($values['email'] === '') {
            $errors['email'] = 'Email is required.';
        } elseif (filter_var($values['email'], FILTER_VALIDATE_EMAIL) === false) {
            $errors['email'] = 'Please enter a valid email address.';
        } elseif (mb_strlen($values['email']) > 150) {
            $errors['email'] = 'Email must be 150 characters or fewer.';
        } elseif ($this->model->emailExists($values['email'], $ignoreId)) {
            $errors['email'] = 'This email is already used by another contact.';
        }

        if ($values['phone'] !== '' && (
            strlen($values['phone']) > 20 ||
            preg_match('/^[0-9+()\-.\s]+$/', $values['phone']) === 0
        )) {
            $errors['phone'] = strlen($values['phone']) > 20
                ? 'Phone must be 20 characters or fewer.'
                : 'Phone may only contain digits, spaces and + ( ) - .';
        }
        if (!in_array($values['group_name'], self::GROUP_OPTIONS, true)) {
            $errors['group_name'] = 'Please choose a valid group.';
        }
        if (mb_strlen($values['notes']) > 5000) {
            $errors['notes'] = 'Notes must be 5000 characters or fewer.';
        }
        return $errors;
    }

    private function setFlash(string $message, string $type): void
    {
        $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    }

    private function redirect(string $route): void
    {
        header('Location: index.php?route=' . rawurlencode($route));
        exit;
    }

    private function render(string $view, array $data): void
    {
        extract($data);
        $viewFile = dirname(__DIR__, 1) . '/views/' . $view . '.php';
        require dirname(__DIR__, 1) . '/views/layout.php';
    }
}
