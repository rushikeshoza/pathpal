<?php

declare(strict_types=1);

namespace Database\Seeders;

use Exception;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class EmailTemplateSeeder extends Seeder
{
    /**
     * @return void
     */
    public function run(): void
    {
        try {
            $this->seedFrontUserVerification();
            $this->seedFrontUserForgotPassword();
            $this->seedAdminWorkplaceEmployeeImportCompleted();
            $this->seedWorkshopBookingConfirmation();
            $this->seedWorkshopCompletionReview();
            $this->seedWorkshopNewAlert();
            $this->command->info('EmailTemplateSeeder: All Email body inserted successfully.');
        } catch (Exception $e) {
            Log::error('EmailTemplateSeeder error: ' . $e->getMessage());
            $this->command->error('EmailTemplateSeeder failed: ' . $e->getMessage());
        }
    }

    /**
     * @return void
     */
    private function seedFrontUserVerification(): void
    {
        DB::table('email_template')->where('email_type', 'front_user_verification')->delete();
        DB::table('email_template')->insert([
            'uuid' => Str::uuid()->toString(),
            'subject' => config('app.name') . ': Confirm Your Email',
            'email_type' => 'front_user_verification',
            'body' => '<!-- Title -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 45px 0 0 0; margin: 0">
                      <span style="font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 22px; line-height: 100%; font-weight: 500; color: #2f3239;">
                        Confirm your email address
                      </span>
                    </td>
                  </tr>
                </table>

                <!-- Body copy -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 22px 0 0 0; margin: 0">
                      <span style="font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        We’re happy you’re here. Let’s get your email verified so you can start using the platform and connect with others through shared experiences.
                      </span>
                    </td>
                  </tr>
                </table>

                <!-- CTA button -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 44px 0 0 0; margin: 0">
                      <!--[if mso]>
                        <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{href}}" style="height: 54px; v-text-anchor: middle; width: 350px;" arcsize="16%" stroke="f" fillcolor="#5B4DFF">
                          <w:anchorlock />
                          <center style="color: #ffffff; font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 14px; font-weight: 500; outline: none;">
                            Verify Email
                          </center>
                        </v:roundrect>
                      <![endif]-->
                      <!--[if !mso]><!-- -->
                      <a href="{{href}}" target="_blank" style="display: inline-block; width: 350px; max-width: 100%; background-color: #5b4dff; color: #ffffff; font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 14px; line-height: 54px; font-weight: 500; text-decoration: none; text-align: center; border-radius: 10px; -webkit-border-radius: 10px; mso-hide: all; outline: none;">
                        Verify Email
                      </a>
                      <!--<![endif]-->
                    </td>
                  </tr>
                </table>

                <!-- Note section -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 40px 0 0 0; margin: 0">
                      <span style="font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        If you did not sign up for this account you can ignore this email and the account will be deleted.
                      </span>
                    </td>
                  </tr>
                </table>',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @return void
     */
    private function seedFrontUserForgotPassword(): void
    {
        DB::table('email_template')->where('email_type', 'front_user_forgot_password')->delete();
        DB::table('email_template')->insert([
            'uuid' => Str::uuid()->toString(),
            'subject' => config('app.name') . ': Forgot Password',
            'email_type' => 'front_user_forgot_password',
            'body' => '<!-- Title -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 45px 0 0 0; margin: 0">
                      <span style="font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 22px; line-height: 100%; font-weight: 500; color: #2f3239;">
                        Password reset requested
                      </span>
                    </td>
                  </tr>
                </table>

                <!-- Body copy -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 22px 0 0 0; margin: 0">
                      <span style="font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        To reset your password with Pathpal, please click on the button below.
                      </span>
                    </td>
                  </tr>
                </table>

                <!-- CTA button -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 44px 0 0 0; margin: 0">
                      <!--[if mso]>
                        <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{href}}" style="height: 54px; v-text-anchor: middle; width: 350px;" arcsize="16%" stroke="f" fillcolor="#5B4DFF">
                          <w:anchorlock />
                          <center style="color: #ffffff; font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 14px; font-weight: 500; outline: none;">
                            Reset my password
                          </center>
                        </v:roundrect>
                      <![endif]-->
                      <!--[if !mso]><!-- -->
                      <a href="{{href}}" target="_blank" style="display: inline-block; width: 350px; max-width: 100%; background-color: #5b4dff; color: #ffffff; font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 14px; line-height: 54px; font-weight: 500; text-decoration: none; text-align: center; border-radius: 10px; -webkit-border-radius: 10px; mso-hide: all; outline: none;">
                        Reset my password
                      </a>
                      <!--<![endif]-->
                    </td>
                  </tr>
                </table>

                <!-- Secondary Info -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 40px 0 0 0; margin: 0">
                      <span style="font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        To keep your account safe, this link will only be valid for 20 minutes. If it’s expired by the time you’re reading this, just hit “Rest Password” again and we’ll send you a fresh link.
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td align="left" style="padding: 18px 0 0 0; margin: 0">
                      <span style="font-family: \'Inter\', Arial, Helvetica, sans-serif; font-size: 13px; line-height: 20px; font-weight: 400; color: #96989a;">
                        If you did not request this password reset, you can ignore this message – it’s possible someone typed in your email address by mistake.
                      </span>
                    </td>
                  </tr>
                </table>',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @return void
     */
    private function seedAdminWorkplaceEmployeeImportCompleted(): void
    {
        DB::table('email_template')->where('email_type', 'admin_workplace_employee_import_completed')->delete();
        DB::table('email_template')->insert([
            'uuid' => Str::uuid()->toString(),
            'subject' => '{{workplace_name}} Workplace Employee Import Completed',
            'email_type' => 'admin_workplace_employee_import_completed',
            'body' => $this->adminWorkplaceEmployeeImportCompletedBodyHtml(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * HTML body aligned with workshop booking template (presentation tables, Inter, brand colors).
     *
     * @return string
     */
    private function adminWorkplaceEmployeeImportCompletedBodyHtml(): string
    {
        return <<<'EOT'
<!-- Title -->
<table
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="border-collapse: collapse"
>
  <tr>
    <td align="left" style="padding: 45px 0 0 0; margin: 0">
      <span
          style="
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            font-size: 22px;
            line-height: 100%;
            font-weight: 500;
            color: #2f3239;
          "
      >
        Employee import completed
      </span>
    </td>
  </tr>
</table>

<!-- Greeting & intro -->
<table
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="border-collapse: collapse"
>
  <tr>
    <td align="left" style="padding: 22px 0 0 0; margin: 0">
      <span
          style="
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            font-size: 15px;
            line-height: 24px;
            font-weight: 400;
            color: #2f3239;
          "
      >
        Hello,<br><br>
        The employee data import for <strong>{{workplace_name}}</strong> has been completed successfully.
      </span>
    </td>
  </tr>
</table>

<!-- Summary heading -->
<table
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="border-collapse: collapse"
>
  <tr>
    <td align="left" style="padding: 28px 0 0 0; margin: 0">
      <span
          style="
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            font-size: 15px;
            line-height: 24px;
            font-weight: 600;
            color: #2f3239;
          "
      >
        Import summary
      </span>
    </td>
  </tr>
</table>

<!-- Summary rows -->
<table
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="margin-top: 12px; border-collapse: collapse;"
>
  <tr>
    <td
        style="
            padding: 5px 0;
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            font-size: 15px;
            color: #2f3239;
        "
    >
      <strong>Total records:</strong> {{total_records}}
    </td>
  </tr>
  <tr>
    <td
        style="
            padding: 5px 0;
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            font-size: 15px;
            color: #2f3239;
        "
    >
      <strong>Successfully imported:</strong> {{success_count}}
    </td>
  </tr>
  <tr>
    <td
        style="
            padding: 5px 0;
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            font-size: 15px;
            color: #2f3239;
        "
    >
      <strong>Failed records:</strong> {{failed_count}}
    </td>
  </tr>
</table>

<!-- Attachments note (optional block from app; empty when no failures/duplicates) -->
<table
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="border-collapse: collapse"
>
  <tr>
    <td align="left" style="padding: 22px 0 0 0; margin: 0">
      {{attachments_note}}
    </td>
  </tr>
</table>

<!-- Closing -->
<table
    role="presentation"
    width="100%"
    cellpadding="0"
    cellspacing="0"
    border="0"
    style="border-collapse: collapse"
>
  <tr>
    <td align="left" style="padding: 28px 0 0 0; margin: 0">
      <span
          style="
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            font-size: 15px;
            line-height: 24px;
            font-weight: 400;
            color: #2f3239;
          "
      >
        Thank you.
      </span>
    </td>
  </tr>
  <tr>
    <td align="left" style="padding: 18px 0 0 0; margin: 0">
      <span
          style="
            font-family: 'Inter', Arial, Helvetica, sans-serif;
            font-size: 15px;
            line-height: 24px;
            font-weight: 400;
            color: #5b4dff;
          "
      >
        Pathpal
      </span>
    </td>
  </tr>
</table>
EOT;
    }

    /**
     * @return void
     */
    private function seedWorkshopBookingConfirmation(): void
    {
        DB::table('email_template')->where('email_type', 'workshop_booking_confirmation')->delete();
        $body = <<<'EOT'
                <!-- Title -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 45px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 22px; line-height: 100%; font-weight: 500; color: #2f3239;">
                        Workshop Scheduled: {{workshop_title}}
                      </span>
                    </td>
                  </tr>
                </table>

                <!-- Body copy -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 22px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        Hi {{user_name}},<br><br>
                        Thank you for scheduling a workshop with us! We’re excited to have you join and take part in this enriching experience. Below are the details for your upcoming session:
                      </span>
                    </td>
                  </tr>
                </table>

                <!-- Details Table -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 18px; border-collapse: collapse;">
                  <tr><td style="padding: 5px 0; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; color: #2f3239;"><strong>Workshop:</strong> {{workshop_title}}</td></tr>
                  <tr><td style="padding: 5px 0; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; color: #2f3239;"><strong>Date & Time:</strong> {{workshop_date}}, {{workshop_time}} {{timezone}}</td></tr>
                  <tr><td style="padding: 5px 0; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; color: #2f3239;"><strong>Duration:</strong> {{duration}} mins</td></tr>
                  <tr><td style="padding: 5px 0; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; color: #2f3239;"><strong>Group Facilitator:</strong> {{facilitator_name}}</td></tr>
                </table>

                <!-- CTA buttons (Add to Calendar) -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 30px 0 0 0; margin: 0">
                      <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                        <tr>
                          <!-- Google Calendar Button -->
                          <td style="padding-right: 15px;">
                            <a href="{{google_url}}" target="_blank" style="display: inline-block; width: 200px; background-color: #5b4dff; color: #ffffff; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 14px; line-height: 48px; font-weight: 500; text-decoration: none; text-align: center; border-radius: 8px; outline: none;">
                              Add to Google Calendar
                            </a>
                          </td>
                          <!-- Outlook Calendar Button -->
                          <td>
                            <a href="{{outlook_url}}" target="_blank" style="display: inline-block; width: 200px; background-color: #ffffff; color: #5b4dff; border: 2px solid #5b4dff; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 14px; line-height: 44px; font-weight: 500; text-decoration: none; text-align: center; border-radius: 8px; outline: none;">
                              Add to Outlook Calendar
                            </a>
                          </td>
                        </tr>
                      </table>
                    </td>
                  </tr>
                </table>
                <!-- Zoom Meeting Link -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse; display: none;">
                  <tr>
                    <td align="left" style="padding: 15px 0 0 0; margin: 0">
                        <a href="{{ics_url}}" style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 14px; color: #5b4dff; text-decoration: underline;">join zoom meeting</a>
                    </td>
                  </tr>
                </table>
                <!-- Closing -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 40px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        No Zoom account? No problem! Just click the link above to join as a guest.
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td align="left" style="padding: 18px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        Looking forward to seeing you there!
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td align="left" style="padding: 22px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        Pathpal 🫶
                      </span>
                    </td>
                  </tr>
                </table>
EOT;

        DB::table('email_template')->insert([
            'uuid' => Str::uuid()->toString(),
            'subject' => 'Workshop Scheduled: {{workshop_title}}',
            'email_type' => 'workshop_booking_confirmation',
            'body' => $body,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @return void
     */
    private function seedWorkshopCompletionReview(): void
    {
        DB::table('email_template')->where('email_type', 'workshop_completion_review')->delete();
        $body = <<<'EOT'
                <!-- Title -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 45px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 22px; line-height: 100%; font-weight: 500; color: #2f3239;">
                        Workshop completed — here’s what’s next
                      </span>
                    </td>
                  </tr>
                </table>

                <!-- Body copy -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 22px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        Thank you for attending our recent workshop on {{workshop_topic}}. We hope you found the session valuable and insightful!
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td align="left" style="padding: 18px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        We truly appreciate your participation and would love to hear your thoughts. If you haven’t already, could you take a moment to leave us a review? Your feedback helps us improve and continue providing quality workshops.
                      </span>
                    </td>
                  </tr>
                </table>

                <!-- CTA button -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 44px 0 0 0; margin: 0">
                      <!--[if mso]>
                        <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{review_url}}" style="height: 54px; v-text-anchor: middle; width: 350px;" arcsize="16%" stroke="f" fillcolor="#5B4DFF">
                          <w:anchorlock />
                          <center style="color: #ffffff; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 14px; font-weight: 500; outline: none;">
                            Submit Review
                          </center>
                        </v:roundrect>
                      <![endif]-->
                      <!--[if !mso]><!-- -->
                      <a href="{{review_url}}" target="_blank" style="display: inline-block; width: 350px; max-width: 100%; background-color: #5b4dff; color: #ffffff; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 14px; line-height: 54px; font-weight: 500; text-decoration: none; text-align: center; border-radius: 10px; -webkit-border-radius: 10px; mso-hide: all; outline: none;">
                        Submit Review
                      </a>
                      <!--<![endif]-->
                    </td>
                  </tr>
                </table>

                <!-- Closing -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 40px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        If you have any additional questions or need further assistance, feel free to reach out to us. We’re here to help!
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td align="left" style="padding: 18px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        Thanks again for being part of our community, and we look forward to seeing you at future workshops.
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td align="left" style="padding: 22px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        Pathpal 🫶
                      </span>
                    </td>
                  </tr>
                </table>
EOT;

        DB::table('email_template')->insert([
            'uuid' => Str::uuid()->toString(),
            'subject' => 'Workshop completed — here’s what’s next',
            'email_type' => 'workshop_completion_review',
            'body' => $body,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @return void
     */
    private function seedWorkshopNewAlert(): void
    {
        DB::table('email_template')->where('email_type', 'workshop_new_alert')->delete();
        $body = <<<'EOT'
                <!-- Title -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 45px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 22px; line-height: 100%; font-weight: 500; color: #2f3239;">
                        New Workshop Available!
                      </span>
                    </td>
                  </tr>
                </table>

                <!-- Body copy -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 22px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        A new workshop is available. Reserve your spot now!
                      </span>
                    </td>
                  </tr>
                </table>

                <!-- Details Table -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin-top: 18px; border-collapse: collapse;">
                  <tr><td style="padding: 5px 0; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; color: #2f3239;"><strong>Workshop:</strong> {{workshop_title}}</td></tr>
                  <tr><td style="padding: 5px 0; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; color: #2f3239;"><strong>Facilitator:</strong> {{facilitator_name}}</td></tr>
                  <tr><td style="padding: 5px 0; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; color: #2f3239;"><strong>Date:</strong> {{workshop_date}}</td></tr>
                  <tr><td style="padding: 5px 0; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; color: #2f3239;"><strong>Time:</strong> {{workshop_time}} {{timezone}}</td></tr>
                  {{workshop_description}}
                </table>

                <!-- CTA button -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 44px 0 0 0; margin: 0">
                      <!--[if mso]>
                        <v:roundrect xmlns:v="urn:schemas-microsoft-com:vml" xmlns:w="urn:schemas-microsoft-com:office:word" href="{{workshop_url}}" style="height: 54px; v-text-anchor: middle; width: 350px;" arcsize="16%" stroke="f" fillcolor="#5B4DFF">
                          <w:anchorlock />
                          <center style="color: #ffffff; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 14px; font-weight: 500; outline: none;">
                            View Workshop
                          </center>
                        </v:roundrect>
                      <![endif]-->
                      <!--[if !mso]><!-- -->
                      <a href="{{workshop_url}}" target="_blank" style="display: inline-block; width: 350px; max-width: 100%; background-color: #5b4dff; color: #ffffff; font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 14px; line-height: 54px; font-weight: 500; text-decoration: none; text-align: center; border-radius: 10px; -webkit-border-radius: 10px; mso-hide: all; outline: none;">
                        View Workshop
                      </a>
                      <!--<![endif]-->
                    </td>
                  </tr>
                </table>

                <!-- Closing -->
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="border-collapse: collapse">
                  <tr>
                    <td align="left" style="padding: 40px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        We look forward to seeing you there!
                      </span>
                    </td>
                  </tr>
                  <tr>
                    <td align="left" style="padding: 22px 0 0 0; margin: 0">
                      <span style="font-family: 'Inter', Arial, Helvetica, sans-serif; font-size: 15px; line-height: 24px; font-weight: 400; color: #2f3239;">
                        Pathpal 🫶
                      </span>
                    </td>
                  </tr>
                </table>
EOT;

        DB::table('email_template')->insert([
            'uuid' => Str::uuid()->toString(),
            'subject' => 'New Workshop Available: {{workshop_title}}',
            'email_type' => 'workshop_new_alert',
            'body' => $body,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
