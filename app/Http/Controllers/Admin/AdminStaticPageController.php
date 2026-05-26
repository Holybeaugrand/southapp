<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminStaticPageController extends Controller
{
    public function index()
    {
        $pages = Page::with('author')->orderBy('nav_order')->latest()->get();
        return view('admin.pages.index', compact('pages'));
    }

    public function create(Request $request)
    {
        $template = $request->query('template');
        $templateData = $template ? $this->getTemplateData($template) : null;
        return view('admin.pages.create', compact('templateData', 'template'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:200',
            'slug'             => 'nullable|string|max:200|unique:pages,slug',
            'content'          => 'nullable|string',
            'excerpt'          => 'nullable|string|max:500',
            'meta_title'       => 'nullable|string|max:200',
            'meta_description' => 'nullable|string|max:300',
            'featured_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'           => 'required|in:draft,published',
            'page_type'        => 'nullable|in:' . implode(',', array_keys(Page::TYPES)),
            'show_in_nav'      => 'nullable|boolean',
            'nav_order'        => 'nullable|integer|min:0',
        ]);

        $data['author_id']   = auth()->id();
        $data['slug']        = Str::slug($data['slug'] ?? $data['title']);
        $data['show_in_nav'] = $request->boolean('show_in_nav');
        $data['page_type']   = $data['page_type'] ?? 'general';

        if ($data['status'] === 'published') {
            $data['published_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')
                ->store('pages', 'public');
        }

        Page::create($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page created.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $data = $request->validate([
            'title'            => 'required|string|max:200',
            'slug'             => ['nullable', 'string', 'max:200', Rule::unique('pages', 'slug')->ignore($page->id)],
            'content'          => 'nullable|string',
            'excerpt'          => 'nullable|string|max:500',
            'meta_title'       => 'nullable|string|max:200',
            'meta_description' => 'nullable|string|max:300',
            'featured_image'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'           => 'required|in:draft,published',
            'page_type'        => 'nullable|in:' . implode(',', array_keys(Page::TYPES)),
            'show_in_nav'      => 'nullable|boolean',
            'nav_order'        => 'nullable|integer|min:0',
        ]);

        $data['slug']        = Str::slug($data['slug'] ?? $data['title']);
        $data['show_in_nav'] = $request->boolean('show_in_nav');
        $data['page_type']   = $data['page_type'] ?? 'general';

        if ($data['status'] === 'published' && ! $page->published_at) {
            $data['published_at'] = now();
        }

        if ($request->hasFile('featured_image')) {
            if ($page->featured_image) Storage::disk('public')->delete($page->featured_image);
            $data['featured_image'] = $request->file('featured_image')
                ->store('pages', 'public');
        }

        $page->update($data);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated.');
    }

    public function destroy(Page $page)
    {
        if ($page->featured_image) Storage::disk('public')->delete($page->featured_image);
        $page->delete();
        return back()->with('success', 'Page deleted.');
    }

    // ── Template content library ───────────────────────────────────────────────

    private function getTemplateData(string $template): ?array
    {
        return match ($template) {
            'privacy' => [
                'title'            => 'Privacy Policy',
                'page_type'        => 'privacy',
                'meta_title'       => 'Privacy Policy — SouthApp',
                'meta_description' => 'Read our privacy policy to understand how we collect, use and protect your personal data.',
                'excerpt'          => 'How we collect, use, and protect your personal information.',
                'content'          => $this->privacyContent(),
            ],
            'terms' => [
                'title'            => 'Terms & Conditions',
                'page_type'        => 'terms',
                'meta_title'       => 'Terms & Conditions — SouthApp',
                'meta_description' => 'Read our terms and conditions of use before using SouthApp.',
                'excerpt'          => 'The rules and guidelines governing the use of SouthApp.',
                'content'          => $this->termsContent(),
            ],
            'help' => [
                'title'            => 'Help Center',
                'page_type'        => 'help',
                'meta_title'       => 'Help Center — SouthApp',
                'meta_description' => 'Find answers to frequently asked questions and learn how to use SouthApp.',
                'excerpt'          => 'Get help with posting listings, managing your account, and more.',
                'content'          => $this->helpContent(),
            ],
            'faq' => [
                'title'            => 'Frequently Asked Questions',
                'page_type'        => 'faq',
                'meta_title'       => 'FAQ — SouthApp',
                'meta_description' => 'Answers to the most common questions about SouthApp.',
                'excerpt'          => 'Quick answers to your most common questions.',
                'content'          => $this->faqContent(),
            ],
            default => null,
        };
    }

    private function privacyContent(): string
    {
        return <<<HTML
<h2>Privacy Policy</h2>
<p><em>Last updated: {date}</em></p>

<p>Welcome to SouthApp. We are committed to protecting your personal information and your right to privacy. If you have any questions or concerns about our policy or our practices with regards to your personal information, please contact us.</p>

<h3>1. What Information We Collect</h3>
<p>We collect information that you provide to us directly, such as:</p>
<ul>
  <li><strong>Account Information:</strong> name, email address, phone number, and password when you register.</li>
  <li><strong>Profile Information:</strong> avatar, bio, and location details you choose to add.</li>
  <li><strong>Listing Information:</strong> title, description, photos, price, location, and contact details for listings you post.</li>
  <li><strong>Communication Data:</strong> messages, inquiries, and reports you submit through our platform.</li>
  <li><strong>Device & Usage Data:</strong> IP address, browser type, pages visited, and interactions with the platform.</li>
</ul>

<h3>2. How We Use Your Information</h3>
<p>We use the information we collect to:</p>
<ul>
  <li>Provide, operate, and maintain the SouthApp platform.</li>
  <li>Process your listings, inquiries, and transactions.</li>
  <li>Send you service-related notifications and updates.</li>
  <li>Improve, personalise, and expand our services.</li>
  <li>Monitor and analyse usage patterns to improve user experience.</li>
  <li>Detect and prevent fraudulent or harmful activity.</li>
</ul>

<h3>3. How We Share Your Information</h3>
<p>We do not sell, trade, or rent your personal information to third parties. We may share your data in the following limited circumstances:</p>
<ul>
  <li><strong>With other users:</strong> Contact details you add to a listing are visible to users who view that listing.</li>
  <li><strong>Service Providers:</strong> We may share data with trusted third-party vendors who assist us in operating our platform.</li>
  <li><strong>Legal Requirements:</strong> We may disclose your information if required by law or to protect the rights and safety of SouthApp and its users.</li>
</ul>

<h3>4. Data Retention</h3>
<p>We retain your personal data for as long as your account is active or as needed to provide services. You may request deletion of your account and associated data by contacting us.</p>

<h3>5. Your Rights</h3>
<p>Depending on your location, you may have the right to:</p>
<ul>
  <li>Access the personal data we hold about you.</li>
  <li>Request correction of inaccurate data.</li>
  <li>Request deletion of your data.</li>
  <li>Object to or restrict processing of your data.</li>
  <li>Data portability.</li>
</ul>

<h3>6. Cookies</h3>
<p>We use cookies and similar tracking technologies to enhance your experience on our platform. You can control cookies through your browser settings.</p>

<h3>7. Security</h3>
<p>We implement appropriate technical and organisational measures to protect your personal information. However, no transmission over the internet is completely secure.</p>

<h3>8. Changes to This Policy</h3>
<p>We may update our Privacy Policy from time to time. We will notify you of significant changes by posting the new policy on this page.</p>

<h3>9. Contact Us</h3>
<p>If you have questions about this Privacy Policy, please contact us at: <a href="mailto:privacy@southapp.co.za">privacy@southapp.co.za</a></p>
HTML;
    }

    private function termsContent(): string
    {
        return <<<HTML
<h2>Terms & Conditions</h2>
<p><em>Last updated: {date}</em></p>

<p>Please read these Terms and Conditions carefully before using SouthApp. By accessing or using our platform, you agree to be bound by these terms.</p>

<h3>1. Acceptance of Terms</h3>
<p>By creating an account or using any part of SouthApp, you confirm that you are at least 18 years of age and agree to these Terms and Conditions.</p>

<h3>2. Use of the Platform</h3>
<p>SouthApp is a community marketplace platform that allows users to post and browse listings for goods, services, and businesses. You agree to:</p>
<ul>
  <li>Use the platform only for lawful purposes.</li>
  <li>Provide accurate and truthful information in your listings and profile.</li>
  <li>Not post fraudulent, misleading, or prohibited content.</li>
  <li>Not engage in spam, harassment, or abusive behaviour.</li>
  <li>Not attempt to circumvent our systems or security measures.</li>
</ul>

<h3>3. Prohibited Content</h3>
<p>You may not post listings or content that includes:</p>
<ul>
  <li>Illegal goods or services.</li>
  <li>Counterfeit or stolen items.</li>
  <li>Adult or sexually explicit material.</li>
  <li>Weapons, explosives, or dangerous substances.</li>
  <li>Hate speech, discriminatory content, or personal attacks.</li>
  <li>Content that infringes on intellectual property rights.</li>
</ul>

<h3>4. Listings & Transactions</h3>
<p>SouthApp is a platform connecting buyers and sellers. We do not participate in transactions and are not responsible for:</p>
<ul>
  <li>The quality, safety, or legality of listed items or services.</li>
  <li>The accuracy of listing descriptions.</li>
  <li>The ability of sellers to sell or buyers to pay.</li>
</ul>
<p>All transactions are between users directly. Exercise caution and good judgement when completing transactions.</p>

<h3>5. Account Responsibilities</h3>
<p>You are responsible for maintaining the confidentiality of your account credentials and for all activities that occur under your account.</p>

<h3>6. Intellectual Property</h3>
<p>All content on SouthApp, excluding user-generated content, is owned by SouthApp and protected by applicable intellectual property laws. User-generated content remains the property of the respective users, but you grant SouthApp a non-exclusive licence to display and distribute your content on the platform.</p>

<h3>7. Termination</h3>
<p>SouthApp reserves the right to suspend or terminate your account at any time for violation of these terms or any behaviour deemed harmful to the platform or community.</p>

<h3>8. Limitation of Liability</h3>
<p>SouthApp is provided "as is" without warranties of any kind. To the fullest extent permitted by law, SouthApp shall not be liable for any indirect, incidental, or consequential damages arising from your use of the platform.</p>

<h3>9. Changes to Terms</h3>
<p>We may revise these terms at any time. Continued use of SouthApp after changes constitutes acceptance of the updated terms.</p>

<h3>10. Governing Law</h3>
<p>These terms are governed by the laws of the Republic of South Africa.</p>

<h3>11. Contact</h3>
<p>For questions about these Terms, contact us at: <a href="mailto:legal@southapp.co.za">legal@southapp.co.za</a></p>
HTML;
    }

    private function helpContent(): string
    {
        return <<<HTML
<h2>Help Center</h2>
<p>Welcome to the SouthApp Help Center. Find answers to common questions and learn how to make the most of our platform.</p>

<h3>Getting Started</h3>

<h4>How do I create an account?</h4>
<p>Tap <strong>Register</strong> on the homepage and fill in your name, email address, and phone number. You'll receive a verification code (OTP) to confirm your account.</p>

<h4>How do I post a listing?</h4>
<ol>
  <li>Log in to your account.</li>
  <li>Tap the <strong>+</strong> button or go to <strong>Sell</strong>.</li>
  <li>Select a category and subcategory.</li>
  <li>Upload at least one photo.</li>
  <li>Fill in the title, description, price, and location.</li>
  <li>Add your contact details and tap <strong>Publish</strong>.</li>
</ol>

<h4>How many photos can I upload?</h4>
<p>You can upload up to 10 photos per listing. The first photo or the one you tap to set as cover will be the main display image.</p>

<h3>Managing Your Listings</h3>

<h4>How do I edit or delete my listing?</h4>
<p>Go to <strong>My Account → My Listings</strong>, then tap on the listing you want to edit. Use the edit icon to make changes or the delete button to remove it.</p>

<h4>How do I mark my item as sold?</h4>
<p>Open your listing and tap <strong>Mark as Sold</strong>. Your listing will be updated and hidden from active listings.</p>

<h3>Buying & Contacting Sellers</h3>

<h4>How do I contact a seller?</h4>
<p>On any listing page, you can:</p>
<ul>
  <li>Tap <strong>Chat on WhatsApp</strong> to message the seller directly.</li>
  <li>Tap <strong>Call</strong> if the seller has provided a phone number.</li>
  <li>Send a <strong>Message</strong> through the SouthApp inquiry system.</li>
</ul>

<h4>Is SouthApp safe to use?</h4>
<p>We recommend the following safety tips:</p>
<ul>
  <li>Meet in public places for in-person transactions.</li>
  <li>Do not pay in advance for items you haven't seen.</li>
  <li>Trust your instincts — if something feels off, don't proceed.</li>
  <li>Report suspicious listings using the report button.</li>
</ul>

<h3>Account & Privacy</h3>

<h4>How do I update my profile?</h4>
<p>Go to <strong>My Account → Profile</strong> to update your name, avatar, phone number, and other details.</p>

<h4>How do I reset my password?</h4>
<p>On the login page, tap <strong>Forgot Password</strong> and enter your registered email address. You'll receive a reset link via email.</p>

<h4>How do I delete my account?</h4>
<p>Contact us at <a href="mailto:support@southapp.co.za">support@southapp.co.za</a> and we will process your account deletion request within 5 business days.</p>

<h3>Technical Issues</h3>

<h4>The app isn't loading properly. What should I do?</h4>
<ul>
  <li>Check your internet connection.</li>
  <li>Clear your browser cache and cookies.</li>
  <li>Try refreshing the page.</li>
  <li>If the issue persists, contact our support team.</li>
</ul>

<h3>Still Need Help?</h3>
<p>Contact us at <a href="mailto:support@southapp.co.za">support@southapp.co.za</a> and we'll get back to you within 24 hours.</p>
HTML;
    }

    private function faqContent(): string
    {
        return <<<HTML
<h2>Frequently Asked Questions</h2>
<p>Here are answers to the questions we hear most often from our community.</p>

<h3>General</h3>

<details>
<summary><strong>What is SouthApp?</strong></summary>
<p>SouthApp is a community marketplace where people can buy and sell goods, offer services, promote businesses, and connect with their local community.</p>
</details>

<details>
<summary><strong>Is SouthApp free to use?</strong></summary>
<p>Yes! Creating an account and posting basic listings is completely free. We may offer optional paid features such as promoted listings in the future.</p>
</details>

<details>
<summary><strong>What can I sell on SouthApp?</strong></summary>
<p>You can sell physical goods, offer services, promote your business, and post community events. Items must be legal and comply with our <a href="/page/terms-conditions">Terms & Conditions</a>.</p>
</details>

<h3>Listings</h3>

<details>
<summary><strong>How do I post a listing?</strong></summary>
<p>Log in, tap "Sell" or the + button, choose a category, upload photos, add details, and publish. Your listing goes live immediately after approval.</p>
</details>

<details>
<summary><strong>How long does my listing stay active?</strong></summary>
<p>Listings remain active until you mark them as sold, deactivate them, or they expire. We'll notify you before expiry.</p>
</details>

<details>
<summary><strong>Can I edit my listing after publishing?</strong></summary>
<p>Yes. Go to My Account → My Listings → Edit on the listing you want to change.</p>
</details>

<details>
<summary><strong>Why was my listing rejected?</strong></summary>
<p>Listings may be rejected if they violate our policies, contain inaccurate information, or include prohibited items. Check your notifications for the reason.</p>
</details>

<h3>Account</h3>

<details>
<summary><strong>How do I verify my account?</strong></summary>
<p>After registering, you'll receive an OTP via SMS or email. Enter the code on the verification screen. Verified accounts get a trust badge.</p>
</details>

<details>
<summary><strong>I forgot my password. What now?</strong></summary>
<p>Click "Forgot Password" on the login page, enter your email, and check your inbox for a reset link.</p>
</details>

<details>
<summary><strong>Can I have multiple accounts?</strong></summary>
<p>No. Each person is permitted one account. Duplicate accounts may be removed.</p>
</details>

<h3>Safety & Trust</h3>

<details>
<summary><strong>How do I report a suspicious listing?</strong></summary>
<p>Open the listing and tap the "Report" button. Our moderation team will review it within 24 hours.</p>
</details>

<details>
<summary><strong>How do I stay safe when meeting buyers/sellers?</strong></summary>
<p>Always meet in a public place, bring a friend if possible, inspect items before payment, and never pay in advance for items you haven't seen.</p>
</details>

<details>
<summary><strong>What are SouthApp badges?</strong></summary>
<p>Badges are trust indicators awarded to verified users, businesses, and active community members. They help buyers identify trustworthy sellers.</p>
</details>

<h3>Businesses</h3>

<details>
<summary><strong>Can I promote my business on SouthApp?</strong></summary>
<p>Yes! Create a Business Profile under My Account → My Businesses. You can add your logo, contact details, operating hours, and more.</p>
</details>

<details>
<summary><strong>How do community ads work?</strong></summary>
<p>Community ads are banner and card ads displayed throughout the platform. Contact our admin team for advertising opportunities.</p>
</details>

<h3>Contact</h3>
<p>Didn't find your answer? Email us at <a href="mailto:support@southapp.co.za">support@southapp.co.za</a>.</p>
HTML;
    }
}
