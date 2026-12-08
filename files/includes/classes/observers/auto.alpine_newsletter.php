<?php
/**
 * Alpine footer newsletter subscribe / confirm handler.
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

class zcObserverAlpineNewsletter extends base
{
    public function __construct()
    {
        $this->attach($this, ['NOTIFY_HEADER_START_INDEX']);
    }

    /**
     * @param mixed $class
     * @param string $eventID
     */
    public function update(&$class, $eventID, $paramsArray = [])
    {
        $action = (string)($_GET['action'] ?? '');
        if ($action === 'alpine_subscribe' && ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            $this->handleSubscribe();
        }
        if ($action === 'alpine_confirm_subscribe') {
            $this->handleConfirm();
        }
    }

    private function handleSubscribe(): void
    {
        global $db, $messageStack;

        if (!alpine_on('FOOTER_NEWSLETTER')) {
            zen_redirect(zen_href_link(FILENAME_DEFAULT));
        }

        if (
            !isset($_POST['securityToken'], $_SESSION['securityToken'])
            || $_POST['securityToken'] !== $_SESSION['securityToken']
        ) {
            $messageStack->add_session('main_content', TEXT_ALPINE_SUBSCRIBE_INVALID, 'error');
            zen_redirect(zen_href_link(FILENAME_DEFAULT));
        }

        $email = strtolower(trim((string)zen_db_prepare_input($_POST['email_address'] ?? '')));
        if ($email === '' || !zen_validate_email($email)) {
            $messageStack->add_session('main_content', TEXT_ALPINE_SUBSCRIBE_INVALID, 'error');
            zen_redirect(zen_href_link(FILENAME_DEFAULT));
        }

        $existing = $db->Execute(
            "SELECT subscriber_id, status, confirm_token
             FROM " . TABLE_ALPINE_NEWSLETTER . "
             WHERE email_address = '" . zen_db_input($email) . "'
             LIMIT 1"
        );

        if (!$existing->EOF && (string)$existing->fields['status'] === 'confirmed') {
            // Keep customer flag aligned for already-confirmed emails.
            alpine_newsletter_sync_customer_flag($email, true);
            $messageStack->add_session('main_content', TEXT_ALPINE_SUBSCRIBE_ALREADY, 'success');
            zen_redirect(zen_href_link(FILENAME_DEFAULT));
        }

        $doubleOptIn = alpine_newsletter_double_optin_enabled();

        if ($doubleOptIn) {
            $token = bin2hex(random_bytes(32));
            if ($existing->EOF) {
                $db->Execute(
                    "INSERT INTO " . TABLE_ALPINE_NEWSLETTER . "
                     (email_address, status, confirm_token, date_added, date_confirmed)
                     VALUES ('" . zen_db_input($email) . "', 'pending', '" . zen_db_input($token) . "', now(), NULL)"
                );
            } else {
                $db->Execute(
                    "UPDATE " . TABLE_ALPINE_NEWSLETTER . "
                     SET status = 'pending',
                         confirm_token = '" . zen_db_input($token) . "',
                         date_confirmed = NULL
                     WHERE subscriber_id = " . (int)$existing->fields['subscriber_id'] . "
                     LIMIT 1"
                );
            }
            alpine_newsletter_send_confirm_email($email, $token);
            $messageStack->add_session('main_content', TEXT_ALPINE_SUBSCRIBE_CONFIRM_SENT, 'success');
            zen_redirect(zen_href_link(FILENAME_DEFAULT));
        }

        if ($existing->EOF) {
            $db->Execute(
                "INSERT INTO " . TABLE_ALPINE_NEWSLETTER . "
                 (email_address, status, confirm_token, date_added, date_confirmed)
                 VALUES ('" . zen_db_input($email) . "', 'confirmed', NULL, now(), now())"
            );
        } else {
            $db->Execute(
                "UPDATE " . TABLE_ALPINE_NEWSLETTER . "
                 SET status = 'confirmed',
                     confirm_token = NULL,
                     date_confirmed = IFNULL(date_confirmed, now())
                 WHERE subscriber_id = " . (int)$existing->fields['subscriber_id'] . "
                 LIMIT 1"
            );
        }
        alpine_newsletter_sync_customer_flag($email, true);
        $messageStack->add_session('main_content', TEXT_ALPINE_SUBSCRIBE_THANKS, 'success');
        zen_redirect(zen_href_link(FILENAME_DEFAULT));
    }

    private function handleConfirm(): void
    {
        global $db, $messageStack;

        $token = preg_replace('/[^a-f0-9]/i', '', (string)($_GET['token'] ?? ''));
        if (strlen($token) < 32) {
            $messageStack->add_session('main_content', TEXT_ALPINE_SUBSCRIBE_CONFIRM_INVALID, 'error');
            zen_redirect(zen_href_link(FILENAME_DEFAULT));
        }

        $row = $db->Execute(
            "SELECT subscriber_id, email_address, status
             FROM " . TABLE_ALPINE_NEWSLETTER . "
             WHERE confirm_token = '" . zen_db_input($token) . "'
             LIMIT 1"
        );

        if ($row->EOF) {
            $messageStack->add_session('main_content', TEXT_ALPINE_SUBSCRIBE_CONFIRM_INVALID, 'error');
            zen_redirect(zen_href_link(FILENAME_DEFAULT));
        }

        if ((string)$row->fields['status'] === 'confirmed') {
            alpine_newsletter_sync_customer_flag((string)$row->fields['email_address'], true);
            $messageStack->add_session('main_content', TEXT_ALPINE_SUBSCRIBE_THANKS, 'success');
            zen_redirect(zen_href_link(FILENAME_DEFAULT));
        }

        $db->Execute(
            "UPDATE " . TABLE_ALPINE_NEWSLETTER . "
             SET status = 'confirmed',
                 confirm_token = NULL,
                 date_confirmed = now()
             WHERE subscriber_id = " . (int)$row->fields['subscriber_id'] . "
             LIMIT 1"
        );
        alpine_newsletter_sync_customer_flag((string)$row->fields['email_address'], true);
        $messageStack->add_session('main_content', TEXT_ALPINE_SUBSCRIBE_THANKS, 'success');
        zen_redirect(zen_href_link(FILENAME_DEFAULT));
    }
}
