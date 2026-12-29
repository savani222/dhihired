<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Author;
use App\Models\Category;
use Illuminate\Database\Seeder;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Hiring Playbooks',
                'slug' => 'hiring-playbooks',
                'description' => 'Structured frameworks for writing job descriptions, running fair interviews, and evaluating candidates.',
                'accent_color' => '#0f766e',
            ],
            [
                'name' => 'Interview Prep',
                'slug' => 'interview-prep',
                'description' => 'Actionable preparation guides for behavioral, technical, and executive interviews.',
                'accent_color' => '#1d4ed8',
            ],
            [
                'name' => 'Resume & Career',
                'slug' => 'resume-career',
                'description' => 'Evidence-based resume advice, portfolio teardowns, and career progression strategies.',
                'accent_color' => '#b45309',
            ],
            [
                'name' => 'Remote & Hybrid Work',
                'slug' => 'remote-hybrid-work',
                'description' => 'Best practices for distributed hiring, asynchronous onboarding, and cross-border teams.',
                'accent_color' => '#7c3aed',
            ],
            [
                'name' => 'Compensation & Offers',
                'slug' => 'compensation-offers',
                'description' => 'Salary benchmarking, offer negotiation tactics, and transparent pay-band design.',
                'accent_color' => '#be123c',
            ],
        ];

        $categoryMap = [];
        foreach ($categories as $cat) {
            $categoryMap[$cat['slug']] = Category::updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $authors = [
            [
                'name' => 'Aarav Mehta',
                'slug' => 'aarav-mehta',
                'role' => 'Head of Talent Research',
                'bio' => 'Aarav has led technical recruiting and structured hiring programs for high-growth software teams for over nine years.',
                'initials' => 'AM',
            ],
            [
                'name' => 'Priya Nair',
                'slug' => 'priya-nair',
                'role' => 'Career & Interview Editor',
                'bio' => 'Priya coaches mid-to-senior professionals on behavioral storytelling, resume positioning, and compensation negotiation.',
                'initials' => 'PN',
            ],
            [
                'name' => 'Daniel Brooks',
                'slug' => 'daniel-brooks',
                'role' => 'Workforce Strategy Contributor',
                'bio' => 'Daniel writes about distributed team operations, async onboarding, and people analytics for modern employers.',
                'initials' => 'DB',
            ],
        ];

        $authorMap = [];
        foreach ($authors as $author) {
            $authorMap[$author['slug']] = Author::updateOrCreate(
                ['slug' => $author['slug']],
                $author
            );
        }

        $articles = [
            [
                'category' => 'hiring-playbooks',
                'author' => 'aarav-mehta',
                'title' => 'How to Design a Structured Interview Loop That Reduces Bias and Hiring Mistakes',
                'slug' => 'how-to-design-structured-interview-loop',
                'excerpt' => 'Unstructured interviews rely on gut instinct and often reward polish over competence. Here is a step-by-step blueprint for building a rubric-driven hiring loop.',
                'reading_time_minutes' => 8,
                'is_featured' => true,
                'days_ago' => 2,
                'content' => <<<'HTML'
<p>Most early-stage and mid-sized companies still run interviews like casual coffee chats. Two interviewers ask overlapping background questions, a third improvises a brainteaser, and the debrief turns into whoever speaks loudest in the room. Research in industrial-organizational psychology has shown for decades that unstructured interviews are one of the weakest predictors of on-the-job performance.</p>

<h2>Why Unstructured Interviews Fail Both Sides</h2>
<p>When every interviewer invents their own questions, candidates are evaluated against moving goalposts. One candidate gets asked about system architecture while another is quizzed on leadership conflict. Without a shared rubric, hiring panels fall back on "culture fit" — which frequently masks affinity bias rather than measuring actual capability.</p>
<p>Candidates feel the friction too. Repeating the same career summary four times signals disorganization and makes strong applicants drop out of the funnel before an offer is even extended.</p>

<h2>Step 1: Define Outcomes Before Writing Questions</h2>
<p>Before scheduling a single screen, the hiring manager and core team should align on a one-page role scorecard. Instead of listing twenty generic traits, focus on three to four concrete outcomes the person must achieve in their first six to twelve months.</p>
<ul>
    <li><strong>Primary technical or functional outcome:</strong> What must this person build, ship, or manage?</li>
    <li><strong>Cross-functional collaboration:</strong> Which teams will they partner with weekly, and what friction do they need to navigate?</li>
    <li><strong>Operating environment:</strong> Are they stepping into an established playbook or creating processes from scratch?</li>
</ul>

<h2>Step 2: Assign One Competency Per Interview Stage</h2>
<p>A four-stage loop should never test the same thing four times. Assign each interviewer a specific slice of the scorecard so the team gathers independent, non-overlapping signal:</p>
<ol>
    <li><strong>Recruiter / Role Alignment Screen (30 mins):</strong> Compensation alignment, location/timezone expectations, motivation, and baseline domain experience.</li>
    <li><strong>Practical Work Sample or Case Review (45–60 mins):</strong> A realistic, time-boxed exercise closely mirroring actual daily work—never unpaid multi-day take-home projects.</li>
    <li><strong>Behavioral &amp; Execution Deep Dive (45 mins):</strong> Past project ownership, trade-offs made under constraints, and how they handled missed deadlines or disagreements.</li>
    <li><strong>Leadership &amp; Stakeholder Collaboration (45 mins):</strong> Communication clarity, mentorship habits, and alignment with company values.</li>
</ol>

<h2>Step 3: Use Anchored 1–4 Scorecards</h2>
<p>Avoid 1–5 scales where everyone picks "3.5" to stay noncommittal. A four-point anchored scale forces a clear decision:</p>
<ul>
    <li><strong>1 — Strong No:</strong> Clear evidence of gaps in core requirements.</li>
    <li><strong>2 — Lean No:</strong> Mixed signals; concerns outweigh strengths.</li>
    <li><strong>3 — Lean Yes:</strong> Meets the bar with minor coachable gaps.</li>
    <li><strong>4 — Strong Yes:</strong> Exceeds the bar with concrete, verifiable evidence.</li>
</ul>
<p>Require every interviewer to submit written notes and their score independently <em>before</em> reading anyone else's feedback. Independent submission eliminates groupthink during the final debrief.</p>

<h2>Key Takeaway</h2>
<p>Structured hiring does not mean robotic interviewing. You can still build genuine rapport while asking consistent, job-relevant questions. Over time, tracking scorecard ratings against 90-day onboarding performance lets your team refine which questions truly predict success.</p>
HTML,
            ],
            [
                'category' => 'hiring-playbooks',
                'author' => 'aarav-mehta',
                'title' => 'Writing Job Descriptions That Attract Qualified Candidates Instead of Wish Lists',
                'slug' => 'writing-job-descriptions-that-attract-qualified-candidates',
                'excerpt' => 'Bloated requirement lists scare away great applicants and flood your inbox with mismatched resumes. Learn how to write clear, honest, high-converting job posts.',
                'reading_time_minutes' => 6,
                'is_featured' => false,
                'days_ago' => 5,
                'content' => <<<'HTML'
<p>A job description is a marketing document and a filtering tool at the same time. Yet many job posts read like a recycled wish list of every skill anyone in the department has ever used. The result is predictable: qualified candidates self-select out because they only meet 75% of the bullets, while spray-and-pray applicants apply anyway.</p>

<h2>Separate "Must-Haves" From "Nice-to-Haves"</h2>
<p>Keep your core requirements section to four or five genuinely non-negotiable skills. Everything else belongs in a clearly labeled "Bonus Experience" section—or should be removed entirely. If someone can learn a tool in two weeks on the job, it is not a hiring requirement.</p>

<h2>Replace Vague Buzzwords With Concrete Context</h2>
<p>Phrases like "fast-paced rockstar" or "self-starter with strong communication skills" tell candidates nothing about the actual job. Instead, describe the real work:</p>
<ul>
    <li><strong>Instead of:</strong> "Must be a strong communicator."<br><strong>Write:</strong> "You will write weekly technical RFCs and present architecture trade-offs to product leadership."</li>
    <li><strong>Instead of:</strong> "5+ years of relevant experience."<br><strong>Write:</strong> "Experience owning production APIs that serve high-throughput customer traffic and debugging latency bottlenecks."</li>
</ul>

<h2>Include Compensation, Location Policy, and Process Transparency</h2>
<p>Publishing a realistic salary band and clear remote/hybrid expectations respects everyone's time. Candidates who know the range upfront rarely drop out at the offer stage over compensation surprises. Adding a short three-line outline of your interview process ("1. 25-min intro call, 2. 60-min practical review, 3. Final team chat") also boosts application completion rates among senior talent.</p>
HTML,
            ],
            [
                'category' => 'interview-prep',
                'author' => 'priya-nair',
                'title' => 'Mastering the STAR Method Without Sounding Rehearsed or Generic',
                'slug' => 'mastering-the-star-method-without-sounding-rehearsed',
                'excerpt' => 'Hiring managers hear hundreds of textbook STAR answers every month. Discover how to add stakes, trade-offs, and measurable impact to stand out.',
                'reading_time_minutes' => 7,
                'is_featured' => true,
                'days_ago' => 7,
                'content' => <<<'HTML'
<p>The STAR framework—Situation, Task, Action, Result—is the gold standard for answering behavioral interview questions. Unfortunately, many candidates spend 70% of their answer explaining the Situation and rush through the Action and Result in thirty seconds. Experienced interviewers immediately notice when a story lacks personal ownership.</p>

<h2>Use the 15 / 15 / 50 / 20 Time Split</h2>
<p>To keep your stories sharp and compelling within a two-to-three-minute window, balance your pacing deliberately:</p>
<ul>
    <li><strong>Situation (15%):</strong> Two sentences of context—company stage, team size, and why the problem mattered.</li>
    <li><strong>Task (15%):</strong> Your specific responsibility, distinct from what the rest of the team was doing.</li>
    <li><strong>Action (50%):</strong> The exact decisions <em>you</em> made, alternatives you rejected, and obstacles you navigated.</li>
    <li><strong>Result (20%):</strong> Quantified business or technical outcomes, plus one honest lesson learned.</li>
</ul>

<h2>Speak in "I" Instead of "We"</h2>
<p>Collaboration matters, but interviewers are hiring you, not your former team. When you say "we redesigned the onboarding flow," follow immediately with "specifically, I audited the drop-off analytics, proposed the three-step checklist, and coordinated QA with two engineers." Clear ownership makes your contribution verifiable.</p>

<h2>Prepare Six Core Stories That Flex Across Questions</h2>
<p>You do not need thirty memorized scripts. Prepare six well-documented stories covering: a major technical or project win, a cross-team conflict, a missed deadline or mistake, a time you pushed back on a stakeholder, a mentorship example, and a project built under severe resource constraints. Nearly any behavioral prompt can be answered cleanly from those six anchors.</p>
HTML,
            ],
            [
                'category' => 'interview-prep',
                'author' => 'priya-nair',
                'title' => '12 Smart Questions to Ask Interviewers That Reveal Real Team Culture',
                'slug' => 'smart-questions-to-ask-interviewers-team-culture',
                'excerpt' => 'The final ten minutes of an interview are your best opportunity to spot red flags and demonstrate strategic thinking. Skip generic questions and ask these instead.',
                'reading_time_minutes' => 6,
                'is_featured' => false,
                'days_ago' => 10,
                'content' => <<<'HTML'
<p>When an interviewer asks, "What questions do you have for me?", saying "None, you covered everything" signals low curiosity. On the other hand, asking questions whose answers are obvious on the company homepage wastes valuable signal. Great questions do two things at once: they show how you think about the role and they uncover what working on the team is genuinely like.</p>

<h2>Questions for the Hiring Manager</h2>
<ul>
    <li>"What would make someone wildly successful in this role six months from now?"</li>
    <li>"What is the biggest bottleneck the team is trying to solve this quarter?"</li>
    <li>"How does feedback typically flow when a project misses a target?"</li>
    <li>"What convinced the last person you hired into a similar role to join?"</li>
</ul>

<h2>Questions for Peer Interviewers</h2>
<ul>
    <li>"What does a normal Tuesday look like for you, and how much of your time goes to meetings versus deep work?"</li>
    <li>"When priorities shift mid-sprint, how are those trade-offs communicated?"</li>
    <li>"What is one thing about the engineering or operational workflow you wish you could improve?"</li>
</ul>

<h2>Questions for Leadership</h2>
<ul>
    <li>"How is the company measuring success for this department over the next year?"</li>
    <li>"Can you share an example of a recent bet the company made that did not work out, and what changed afterward?"</li>
</ul>
<p>Pay close attention not just to the words, but to how specific and consistent the answers are across different interviewers.</p>
HTML,
            ],
            [
                'category' => 'resume-career',
                'author' => 'priya-nair',
                'title' => 'How to Write an ATS-Friendly Resume That Still Reads Great to Humans',
                'slug' => 'ats-friendly-resume-that-reads-great-to-humans',
                'excerpt' => 'Modern Applicant Tracking Systems rarely reject resumes over secret keywords—human recruiters reject cluttered layouts. Here is how to structure a crisp, high-impact resume.',
                'reading_time_minutes' => 7,
                'is_featured' => true,
                'days_ago' => 12,
                'content' => <<<'HTML'
<p>There is a lot of myth-making around Applicant Tracking Systems (ATS). Most modern recruiting platforms do not use mysterious AI bots to auto-reject resumes because of a missing font. Instead, ATS software parses your PDF into searchable fields so a human recruiter can scan your background in six to ten seconds.</p>

<h2>Stick to Clean, Single-Column Structure</h2>
<p>Multi-column infographics, skill progress bars, and heavy graphics often scramble text extraction when parsed by recruiting software. A clean single-column layout with standard section headings—<strong>Summary</strong>, <strong>Experience</strong>, <strong>Skills</strong>, and <strong>Education</strong>—ensures both parsers and human eyes read your career story in the intended order.</p>

<h2>Turn Duties Into Outcomes</h2>
<p>The biggest resume mistake is copying bullets from your old job description. Recruiters already know what a Product Manager or Backend Engineer does; they want to know how well you did it.</p>
<ul>
    <li><strong>Weak:</strong> "Responsible for managing customer support tickets and improving response times."</li>
    <li><strong>Strong:</strong> "Reduced median first-response time from 14 hours to 3.5 hours by introducing automated ticket triage and 18 self-serve help guides."</li>
</ul>

<h2>Tailor the Top Third of Page One</h2>
<p>You do not need to rewrite your entire resume for every application. Focus on the top third of the first page: a concise three-line headline summary and the first three bullets of your most recent role. Mirror the exact domain terminology used in the target role description where it genuinely reflects your experience.</p>
HTML,
            ],
            [
                'category' => 'resume-career',
                'author' => 'daniel-brooks',
                'title' => 'Transitioning Into Tech or Product Roles Without Starting From Zero',
                'slug' => 'transitioning-into-tech-or-product-roles',
                'excerpt' => 'Career pivots fail when applicants hide their previous domain expertise. Learn how to position transferable skills and build credible proof of work.',
                'reading_time_minutes' => 8,
                'is_featured' => false,
                'days_ago' => 15,
                'content' => <<<'HTML'
<p>Switching industries—from finance to product operations, or from customer success to solutions engineering—often feels like starting over at the bottom of the ladder. In reality, hiring managers value domain context deeply when it is paired with verifiable execution.</p>

<h2>Anchor on Adjacent Roles First</h2>
<p>The highest-probability career pivot is a single-step move rather than a double leap. If you work in healthcare operations and want to move into software product management, target healthtech companies where your regulatory and workflow knowledge gives you an immediate edge over generalist candidates.</p>

<h2>Build Small, Public Proof of Work</h2>
<p>Certifications alone rarely unlock interviews for career switchers. Instead, create two or three concrete artifacts that demonstrate how you think:</p>
<ul>
    <li>A teardown of an existing product's onboarding flow with prioritized UX recommendations.</li>
    <li>A lightweight automation script, dashboard, or public GitHub repository solving a real workflow bottleneck.</li>
    <li>A documented case study showing how you improved a measurable metric in your current non-tech role.</li>
</ul>
<p>When you lead with domain insight plus tangible proof of work, you stop competing as an entry-level generalist and start interviewing as a specialist with rare context.</p>
HTML,
            ],
            [
                'category' => 'remote-hybrid-work',
                'author' => 'daniel-brooks',
                'title' => 'Async Onboarding: How Distributed Teams Ramp New Hires in 30 Days',
                'slug' => 'async-onboarding-distributed-teams-30-days',
                'excerpt' => 'Dropping a new remote hire into twenty Slack channels and hoping for the best leads to early churn. Use this structured 30-day async onboarding playbook.',
                'reading_time_minutes' => 7,
                'is_featured' => false,
                'days_ago' => 18,
                'content' => <<<'HTML'
<p>In a physical office, new hires absorb unwritten norms by sitting near teammates and overhearing quick hallway decisions. In a remote or hybrid company, that ambient context disappears. Without deliberate onboarding documentation, remote hires spend their first month hesitant to ask "obvious" questions.</p>

<h2>Week 1: Clarity, Access, and One Small Win</h2>
<p>Before day one, every tool account, repository permission, and payroll form should be ready. Pair the new hire with an onboarding buddy outside their direct reporting line, and assign one small, low-risk task they can ship by Friday. Early momentum builds confidence immediately.</p>

<h2>Weeks 2–4: Written Context Over Calendar Overload</h2>
<p>Resist the urge to pack a new hire's calendar with fifteen back-to-back Zoom introductions. Instead, maintain a living "Start Here" handbook covering:</p>
<ul>
    <li>How decisions are documented and where RFCs or memos live.</li>
    <li>Communication norms (when to use async threads vs. live calls).</li>
    <li>Key team metrics and how their role directly influences them.</li>
</ul>
<p>Schedule brief 15-minute coffee chats spaced across the first month so relationships form naturally without inducing video fatigue.</p>
HTML,
            ],
            [
                'category' => 'remote-hybrid-work',
                'author' => 'daniel-brooks',
                'title' => 'Evaluating Remote Candidates: Signals That Actually Predict Async Success',
                'slug' => 'evaluating-remote-candidates-async-success',
                'excerpt' => 'Great in-person communicators do not always thrive in distributed environments. Here is what hiring teams should look for when hiring remotely.',
                'reading_time_minutes' => 6,
                'is_featured' => false,
                'days_ago' => 21,
                'content' => <<<'HTML'
<p>Remote work rewards a distinct set of habits that traditional office interviews rarely test. Charisma on a video call is not the same as writing clear updates when teammates are asleep eight time zones away.</p>

<h2>1. Written Clarity and Structured Thinking</h2>
<p>Ask candidates to summarize a complex past project or respond to a short scenario in writing before the final round. Look for concise formatting, clear assumptions, and direct answers rather than walls of unedited prose.</p>

<h2>2. Proactive Unblocking</h2>
<p>In a distributed team, waiting silently until the next standup wastes a full day. During behavioral interviews, ask: <em>"Tell me about a time you were blocked on a dependency and had no immediate manager guidance. What did you do?"</em> Strong remote hires document what they tried, propose two options, and tag the right person clearly.</p>

<h2>3. Comfortable Ownership Without Micromanagement</h2>
<p>Look for candidates who naturally define milestones, surface risks early, and close feedback loops without needing daily check-ins. Those habits keep distributed teams fast and calm.</p>
HTML,
            ],
            [
                'category' => 'compensation-offers',
                'author' => 'aarav-mehta',
                'title' => 'Salary Negotiation for Mid-Career Professionals: Data, Timing, and Scripts',
                'slug' => 'salary-negotiation-mid-career-data-timing-scripts',
                'excerpt' => 'Most professionals leave compensation on the table simply because they hesitate to ask calmly. Use these market-backed principles to negotiate with confidence.',
                'reading_time_minutes' => 7,
                'is_featured' => false,
                'days_ago' => 24,
                'content' => <<<'HTML'
<p>Negotiating a job offer does not have to feel adversarial. In fact, most experienced recruiters expect a thoughtful conversation once an offer is extended. The key is approaching negotiation as collaborative problem-solving grounded in market data and total compensation.</p>

<h2>Know When You Have Leverage</h2>
<p>Your strongest leverage is right after the company decides they want to hire you—and before you verbally accept. Avoid anchoring yourself too early during the first recruiter screen; instead, ask for the budgeted range for the level first.</p>

<h2>Evaluate Total Compensation, Not Just Base Salary</h2>
<p>If a company has strict base-salary bands, there are often other levers available: signing bonuses to offset forfeited equity or bonuses, performance review timing, professional development stipends, or flexible remote allowances.</p>

<h2>A Calm, Effective Negotiation Script</h2>
<blockquote>
    "Thank you so much for the offer—I'm genuinely excited about the team and the roadmap. Based on my research for this scope and my experience leading similar launches, I was targeting a base closer to [Target]. Is there flexibility to bridge that gap, either on base or through a sign-on component?"
</blockquote>
<p>Keep your tone appreciative, specific, and collaborative. Even when a company cannot move the base number, clear communication sets a respectful foundation for day one.</p>
HTML,
            ],
            [
                'category' => 'compensation-offers',
                'author' => 'aarav-mehta',
                'title' => 'How Growing Companies Build Transparent Pay Bands Without Breaking Budgets',
                'slug' => 'how-growing-companies-build-transparent-pay-bands',
                'excerpt' => 'Ad-hoc salary decisions create internal inequity and retention risk. Here is a practical way to introduce leveled compensation bands at 20 to 200 employees.',
                'reading_time_minutes' => 6,
                'is_featured' => false,
                'days_ago' => 27,
                'content' => <<<'HTML'
<p>In the first dozen hires, salaries are often negotiated case by case. By the time a company reaches 30 or 50 employees, that informality catches up: two engineers doing identical work end up earning 20% apart simply because one negotiated harder or joined in a tighter market.</p>

<h2>Start With a Simple 4-to-5 Level Career Ladder</h2>
<p>You do not need an enterprise HR consultancy to establish fairness. Define four or five clear levels per function (for example: Associate, Mid-Level, Senior, Staff/Lead) with concise expectations around scope, autonomy, and mentorship.</p>

<h2>Anchor Bands to Market Percentiles</h2>
<p>Choose a consistent market benchmark—such as the 50th or 75th percentile for your target hiring geography—and set each band with a clear minimum, midpoint, and maximum (typically a 20%–30% spread). New hires typically enter between the 25th and 60th percentile of the band depending on demonstrated readiness.</p>

<h2>Audit Existing Pay Before Publishing</h2>
<p>Before sharing bands internally, run an equity audit across your current team. Budgeting a small correction pool to bring underpaid high performers into their proper band prevents resentment and builds lasting trust.</p>
HTML,
            ],
        ];

        foreach ($articles as $item) {
            Article::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categoryMap[$item['category']]->id,
                    'author_id' => $authorMap[$item['author']]->id,
                    'title' => $item['title'],
                    'excerpt' => $item['excerpt'],
                    'content' => $item['content'],
                    'reading_time_minutes' => $item['reading_time_minutes'],
                    'is_featured' => $item['is_featured'],
                    'is_published' => true,
                    'published_at' => now()->subDays($item['days_ago']),
                    'meta_title' => $item['title'] . ' | DhiHired',
                    'meta_description' => $item['excerpt'],
                ]
            );
        }
    }
}
