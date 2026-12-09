<?php
/*
 +--------------------------------------------------------------------+
 | Copyright CiviCRM LLC. All rights reserved.                        |
 |                                                                    |
 | This work is published under the GNU AGPLv3 license with some      |
 | permitted exceptions and without any warranty. For full license    |
 | and copyright information, see https://civicrm.org/licensing       |
 +--------------------------------------------------------------------+
 */

/**
 * A mail send error whose message is written for the person who sent the email.
 *
 * Throw this from a mailer, or from a FilteredPearMailer filter, when the user
 * can fix the problem themselves (eg "the message is too large - remove an
 * attachment"). CRM_Utils_Mail::send() shows its message in the status popup.
 * Other send errors can contain server details, so they are only logged and
 * the user sees a generic message.
 *
 * The message should be translated, plain text and safe to show to anyone who
 * can send email. It is escaped before it is shown.
 */
class CRM_Utils_Mail_UserFacingException extends CRM_Core_Exception {

}
