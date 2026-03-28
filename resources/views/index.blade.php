<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Birdlin - Marketing Landing</title>
    <link
      href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{asset('assets/css/birdlin.css')}}" />
<link rel="stylesheet" href="{{asset('assets/css/index.css')}}" />
  </head>
  <body>
    <div class="scroll-progress" id="scrollProgress"></div>
    <button
      class="back-to-top"
      id="backToTop"
      type="button"
      aria-label="Back to top"
    >
      <span class="back-to-top-inner">
        <span class="back-to-top-arrow" aria-hidden="true">
          <svg viewBox="0 0 24 24">
            <path d="M12 18V6" />
            <path d="M7.5 10.5L12 6l4.5 4.5" />
          </svg>
        </span>
        <span class="back-to-top-value" id="backToTopValue">0%</span>
      </span>
    </button>
    <nav class="mk-nav">
      <div class="wrap mk-nav-in">
        <a class="brand" href="index.html">
          <span class="brand-mark"
            ><svg viewBox="0 0 16 16">
              <path
                d="M8 2C5.8 2 4 3.8 4 6c0 1.4.7 2.6 1.8 3.4V11h4.4V9.4C11.3 8.6 12 7.4 12 6c0-2.2-1.8-4-4-4z"
              />
              <circle cx="5.5" cy="12.5" r="1.2" />
              <circle cx="10.5" cy="12.5" r="1.2" /></svg
          ></span>
          Birdlin
        </a>
        <div class="mk-links">
          <a href="#home">Home</a>
          <a href="#services">Services</a>
          <a href="#features">Features</a>
          <a href="#pricing">Pricing</a>
          <a href="#blog">Blog</a>
          <a href="#contact">Contact</a>
        </div>
        <div class="mk-nav-cta">
          <a class="btn ghost" href="{{route('login')}}">Sign In</a>
          <a class="btn primary" href="login.html">Start Free Trial</a>
        </div>
      </div>
    </nav>

    <main class="wrap" id="home">
      <section class="hero">
        <div class="hero-box">
          <div class="hero-copy">
            <span class="kicker">Inbound calls + leads + bookings</span>
            <h1>Birdlin dashboard helps your team convert calls faster.</h1>
            <p>
              Manage agent operations, client visibility, and admin controls
              from one workflow built for answering services and multi-business
              call management.
            </p>
            <div class="hero-cta">
              <a class="btn primary" href="login.html">Get Started</a>
              <a class="btn ghost" href="agent_dashboard.html"
                >View Agent Dashboard</a
              >
            </div>
            <div class="hero-metrics">
              <div class="metric">
                <b data-counter="94" data-suffix="%">94%</b
                ><span>Calls answered</span>
              </div>
              <div class="metric">
                <b data-counter="66" data-suffix="%">66%</b
                ><span>Booking conversion</span>
              </div>
              <div class="metric">
                <b>32/100</b><span>Example plan usage</span>
              </div>
            </div>
          </div>
          <div class="hero-visual">
            <div class="device">
              <h4>Agent Workspace</h4>
              <p>
                Incoming call detected, script loaded, lead details captured in
                real time.
              </p>
              <span class="pill">Live session</span>
            </div>
            <div class="device">
              <h4>Client Portal</h4>
              <p>
                Bookings, call logs, recordings, and monthly usage are visible
                in one page.
              </p>
              <span class="pill">Auto synced</span>
            </div>
            <div class="device">
              <h4>Admin Control</h4>
              <p>
                Track revenue, onboard clients, manage agents, and monitor
                quality score.
              </p>
              <span class="pill">Platform level</span>
            </div>
          </div>
        </div>

        <div class="trust">
          <h3>Trusted by growing service teams and local business operators</h3>
          <div class="logo-row">
            <div class="logo-cell">Mike's Plumbing</div>
            <div class="logo-cell">Smith HVAC</div>
            <div class="logo-cell">Capitol Roofing</div>
            <div class="logo-cell">Clean & Shine</div>
            <div class="logo-cell">Ace Electrical</div>
            <div class="logo-cell">TruHome Mgmt</div>
          </div>
        </div>
      </section>

      <section class="section" id="services">
        <div class="section-head">
          <h2>Take your call operations to the next level</h2>
          <p>
            Landing layout now uses dedicated marketing navigation and section
            flow, not dashboard navigation.
          </p>
        </div>
        <div class="card-grid">
          <article class="service">
            <div class="service-ic">1</div>
            <h3>Cross Platform</h3>
            <p>
              One workflow for agent, client, and admin interfaces with shared
              data state.
            </p>
          </article>
          <article class="service">
            <div class="service-ic">2</div>
            <h3>Social Media Intake</h3>
            <p>
              Capture inquiry source and route leads with context for better
              responses.
            </p>
          </article>
          <article class="service">
            <div class="service-ic">3</div>
            <h3>Brand Identity</h3>
            <p>
              Present a consistent communication style during high-volume call
              sessions.
            </p>
          </article>
          <article class="service">
            <div class="service-ic">4</div>
            <h3>Customer Service</h3>
            <p>
              Agent scripts and quality notes help teams deliver better caller
              outcomes.
            </p>
          </article>
          <article class="service">
            <div class="service-ic">5</div>
            <h3>Social Advertising</h3>
            <p>
              Track campaign outcomes by connecting call source to booking
              conversion.
            </p>
          </article>
          <article class="service">
            <div class="service-ic">6</div>
            <h3>Content Creation</h3>
            <p>
              Structured logs create usable insights for follow-up messaging and
              support.
            </p>
          </article>
        </div>

        <!-- <div class="info-wrap">
          <div class="info-head">
            <div>
              <h3>Live Performance Infographic</h3>
              <p>
                Visual snapshot for call volume, conversion quality, and
                pipeline health across agent and client operations.
              </p>
            </div>
          </div>
          <div class="info-grid">
            <article class="chart-box">
              <h4>Conversion Split</h4>
              <p>How handled calls turn into outcomes this month.</p>
              <div class="donut-wrap">
                <div class="donut" id="convDonut" data-value="66">
                  <div class="donut-center" id="convDonutVal">66%</div>
                </div>
                <div class="legend">
                  <div>
                    <span class="dot" style="background: var(--mk-brand)"></span
                    >Booked 66%
                  </div>
                  <div>
                    <span class="dot" style="background: #a5b4fc"></span
                    >Follow-up 21%
                  </div>
                  <div>
                    <span class="dot" style="background: #d9e7e5"></span
                    >Unqualified 13%
                  </div>
                </div>
              </div>
            </article>
            <article class="chart-box">
              <h4>Weekly Throughput</h4>
              <p>Operational velocity by week.</p>
              <div class="bars">
                <div class="bar-row">
                  <div class="bar-meta">
                    <span>Week 1</span><span>58 calls</span>
                  </div>
                  <div class="bar-track">
                    <div class="bar-fill" data-width="58%"></div>
                  </div>
                </div>
                <div class="bar-row">
                  <div class="bar-meta">
                    <span>Week 2</span><span>72 calls</span>
                  </div>
                  <div class="bar-track">
                    <div class="bar-fill alt" data-width="72%"></div>
                  </div>
                </div>
                <div class="bar-row">
                  <div class="bar-meta">
                    <span>Week 3</span><span>84 calls</span>
                  </div>
                  <div class="bar-track">
                    <div class="bar-fill" data-width="84%"></div>
                  </div>
                </div>
                <div class="bar-row">
                  <div class="bar-meta">
                    <span>Week 4</span><span>93 calls</span>
                  </div>
                  <div class="bar-track">
                    <div class="bar-fill blue" data-width="93%"></div>
                  </div>
                </div>
              </div>
            </article>
          </div>
          <div class="timeline">
            <div class="tl">
              <b>Intake</b><span>Call tagged and agent matched instantly.</span>
            </div>
            <div class="tl">
              <b>Qualification</b
              ><span>Lead quality and urgency detected.</span>
            </div>
            <div class="tl">
              <b>Booking</b><span>Appointment created in client timeline.</span>
            </div>
            <div class="tl">
              <b>Reporting</b><span>Usage and performance updated live.</span>
            </div>
          </div>
        </div> -->
      </section>

      <section class="section" id="features">
        <div class="dual">
          <div class="panel">
            <h3>We facilitate strategy and system design</h3>
            <p>
              Birdlin brings call workflows, lead capture, appointments, and
              billing monitoring into a clean operational model for service
              companies.
            </p>
            <div class="feature-list">
              <div class="feat">
                <h4>Smart Installation Tools</h4>
                <p>
                  Launch role-based flows quickly and keep operations organized.
                </p>
              </div>
              <div class="feat">
                <h4>Employee Assessments</h4>
                <p>
                  Review quality and productivity through dashboard indicators.
                </p>
              </div>
              <div class="feat">
                <h4>Collaborative Core</h4>
                <p>Client and agent information stays synchronized.</p>
              </div>
              <div class="feat">
                <h4>Unlimited Ways To Work</h4>
                <p>Use modular sections as your SaaS setup evolves.</p>
              </div>
            </div>
          </div>
          <div class="panel">
            <h3 style="font-size: 26px">Dashboard Access</h3>
            <p>
              Jump directly into each workspace while keeping this landing style
              separate from dashboard UI.
            </p>
            <div style="display: grid; gap: 8px; margin-top: 12px">
              <a
                class="btn ghost"
                style="justify-content: flex-start"
                href="agent_dashboard.html"
                >Open Agent Dashboard</a
              >
              <a
                class="btn ghost"
                style="justify-content: flex-start"
                href="client_dashboard.html"
                >Open Client Portal</a
              >
              <a
                class="btn ghost"
                style="justify-content: flex-start"
                href="admin_dashboard.html"
                >Open Admin Panel</a
              >
              <a
                class="btn primary"
                style="justify-content: flex-start"
                href="login.html"
                >Go To Sign In</a
              >
            </div>
          </div>
        </div>

        <div class="process">
          <div class="image-box">
            <img
              src="assets/img/placeholders/colaboration.jpg"
              alt="Team collaboration placeholder image"
            />
          </div>
          <div class="steps">
            <h3>Bring target users together with one social-call workflow</h3>
            <div class="step-list">
              <div class="step">
                <span class="num">1</span>
                <div>
                  <b>Discover needs</b
                  ><span
                    >Understand call patterns and identify client service
                    priorities.</span
                  >
                </div>
              </div>
              <div class="step">
                <span class="num">2</span>
                <div>
                  <b>Build your strategy</b
                  ><span
                    >Define scripts, outcomes, and routing logic for every team
                    role.</span
                  >
                </div>
              </div>
              <div class="step">
                <span class="num">3</span>
                <div>
                  <b>Activate and scale</b
                  ><span
                    >Use reporting insights to improve booking conversion and
                    service quality.</span
                  >
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="stats">
          <div class="stats-left">
            <h3>See why teams trust Birdlin worldwide</h3>
            <p>
              A professional call workflow improves responsiveness, data
              quality, and revenue consistency across clients.
            </p>
          </div>
          <div class="stat-grid">
            <div class="stat-card">
              <b data-counter="465" data-suffix="k">465k</b
              ><span>Social followers reached</span>
            </div>
            <div class="stat-card">
              <b data-counter="5000" data-suffix="+">5000+</b
              ><span>Managed calls in sample set</span>
            </div>
            <div class="stat-card">
              <b data-counter="756" data-suffix="+">756+</b
              ><span>Qualified leads</span>
            </div>
            <div class="stat-card">
              <b data-counter="100" data-suffix="%">100%</b
              ><span>Role-based visibility</span>
            </div>
          </div>
        </div>
      </section>

      <section class="section" id="pricing">
        <div class="pricing">
          <div class="price-head">
            <h2>Choose The Best Plan</h2>
            <p>Transparent monthly pricing with role-ready workflow access.</p>
          </div>
          <div class="price-grid">
            <article class="price-card">
              <h3>Trial Plan</h3>
              <div class="price">$0 <small>/14 days</small></div>
              <ul class="price-list">
                <li>Up to 20 calls</li>
                <li>1 client workspace</li>
                <li>Basic lead capture</li>
                <li>Email support</li>
              </ul>
              <a
                class="btn ghost"
                style="margin-top: 10px; width: 100%"
                href="login.html"
                >Start Trial</a
              >
            </article>
            <article class="price-card mid">
              <h3>Standard</h3>
              <div class="price">$299 <small>/month</small></div>
              <ul class="price-list">
                <li>40 calls included</li>
                <li>Agent + client dashboards</li>
                <li>Booking + usage views</li>
                <li>Priority support</li>
              </ul>
              <a
                class="btn primary"
                style="margin-top: 10px; width: 100%"
                href="login.html"
                >Get Started</a
              >
            </article>
            <article class="price-card">
              <h3>Enterprise</h3>
              <div class="price">$549 <small>/month</small></div>
              <ul class="price-list">
                <li>100 calls included</li>
                <li>All 3 role dashboards</li>
                <li>Advanced reporting</li>
                <li>Admin controls</li>
              </ul>
              <a
                class="btn ghost"
                style="margin-top: 10px; width: 100%"
                href="login.html"
                >Request Demo</a
              >
            </article>
          </div>
        </div>
      </section>

      <section class="section">
        <div class="testimonials">
          <div class="quote-side">
            <h3>What our customers are saying</h3>
            <p>
              Teams using Birdlin report faster response times, fewer missed
              calls, and more reliable appointment conversion.
            </p>
          </div>
          <div class="quote-grid">
            <article class="quote">
              <b>Mike T. - Plumbing Owner</b>
              <p>
                Missed calls kam hui aur booked appointments clearly improve
                hue.
              </p>
            </article>
            <article class="quote">
              <b>Sara R. - Operations Manager</b>
              <p>
                Agent dashboard flow practical hai, notes aur booking same
                screen par complete hoti hai.
              </p>
            </article>
            <article class="quote">
              <b>Jay C. - Reception Team Lead</b>
              <p>
                Role-based panels ne training time kam kiya aur quality track
                karna easy hua.
              </p>
            </article>
            <article class="quote">
              <b>Alyssa P. - Admin</b>
              <p>
                Client onboarding aur revenue monitoring ek hi panel me dekhna
                helpful hai.
              </p>
            </article>
          </div>
        </div>

        <div class="expert" id="contact">
          <div class="expert-photo">
            <img
              src="assets/img/placeholders/marketing.jpg"
              alt="Marketing consultation placeholder image"
            />
          </div>
          <div class="expert-copy">
            <h3>Want to talk to a marketing expert?</h3>
            <p>
              Share your current setup and we will help you map the right
              Birdlin workflow for your call volume and team size.
            </p>
            <div
              style="margin-top: 14px; display: flex; gap: 8px; flex-wrap: wrap"
            >
              <a class="btn primary" href="login.html">Book A Call</a>
              <a class="btn ghost" href="admin_dashboard.html"
                >View Platform Demo</a
              >
            </div>
          </div>
        </div>

        <div class="blog" id="blog">
          <div class="blog-head">
            <h3>From our blog</h3>
            <a href="#">View all posts</a>
          </div>
          <div class="blog-grid">
            <article class="post">
              <div class="thumb">
                <img
                  src="assets/img/placeholders/img1.jpg"
                  alt="Blog placeholder: call script guide"
                />
              </div>
              <div class="post-copy">
                <h4>How to design a high-conversion call script</h4>
                <p>Practical script structure for better booking rates.</p>
              </div>
            </article>
            <article class="post">
              <div class="thumb">
                <img
                  src="assets/img/placeholders/img2.jpg"
                  alt="Blog placeholder: lead quality tracking"
                />
              </div>
              <div class="post-copy">
                <h4>Tracking lead quality across service teams</h4>
                <p>Set up lead stages for cleaner follow-up.</p>
              </div>
            </article>
            <article class="post">
              <div class="thumb">
                <img
                  src="assets/img/placeholders/img3.jpg"
                  alt="Blog placeholder: billing metrics"
                />
              </div>
              <div class="post-copy">
                <h4>Using usage metrics for smarter billing</h4>
                <p>Make overage calculations transparent to clients.</p>
              </div>
            </article>
            <article class="post">
              <div class="thumb">
                <img
                  src="assets/img/placeholders/img1.jpg"
                  alt="Blog placeholder: role-based SaaS UX"
                />
              </div>
              <div class="post-copy">
                <h4>Role-based SaaS UX for call operations</h4>
                <p>Why agent, client, and admin interfaces should differ.</p>
              </div>
            </article>
          </div>
        </div>

        <div class="news">
          <div>
            <h3>Subscribe our newsletter</h3>
            <p>
              Get updates on onboarding workflows, dashboard improvements, and
              conversion strategy.
            </p>
          </div>
          <form
            class="news-form"
            onsubmit="
              event.preventDefault();
              this.reset();
              alert('Subscribed successfully');
            "
          >
            <input type="email" placeholder="Enter your email" required />
            <button class="btn primary" type="submit">Subscribe</button>
          </form>
        </div>
      </section>
    </main>

    <footer class="mk-footer">
      <div class="wrap mk-foot-in">
        <div class="foot-grid">
          <div>
            <a class="brand" href="index.html" style="font-size: 18px"
              ><span class="brand-mark" style="width: 30px; height: 30px"
                ><svg viewBox="0 0 16 16">
                  <path
                    d="M8 2C5.8 2 4 3.8 4 6c0 1.4.7 2.6 1.8 3.4V11h4.4V9.4C11.3 8.6 12 7.4 12 6c0-2.2-1.8-4-4-4z"
                  />
                  <circle cx="5.5" cy="12.5" r="1.2" />
                  <circle cx="10.5" cy="12.5" r="1.2" /></svg></span
              >Birdlin</a
            >
            <p
              style="
                margin: 10px 0 0;
                color: #5f7073;
                font-size: 12px;
                line-height: 1.7;
              "
            >
              Scalable receptionist platform for call handling, lead capture,
              bookings, and multi-client growth.
            </p>
          </div>
          <div>
            <h4 class="foot-title">Product</h4>
            <a class="foot-link" href="agent_dashboard.html">Agent Dashboard</a>
            <a class="foot-link" href="client_dashboard.html">Client Portal</a>
            <a class="foot-link" href="admin_dashboard.html">Admin Panel</a>
          </div>
          <div>
            <h4 class="foot-title">Resources</h4>
            <a class="foot-link" href="#features">Features</a>
            <a class="foot-link" href="#pricing">Pricing</a>
            <a class="foot-link" href="#blog">Blog</a>
          </div>
          <div>
            <h4 class="foot-title">Support</h4>
            <a class="foot-link" href="login.html">Sign In</a>
            <a class="foot-link" href="#contact">Contact</a>
            <a class="foot-link" href="#">Help Center</a>
          </div>
        </div>
        <div class="legal">
          <span>Copyright 2026 Birdlin. All rights reserved.</span>
          <span>Landing UI separated from dashboard navigation by design.</span>
        </div>
      </div>
    </footer>
    <script>
      const progressBar = document.getElementById("scrollProgress");
      const backToTopBtn = document.getElementById("backToTop");
      const backToTopValue = document.getElementById("backToTopValue");
      const updateProgress = () => {
        const win = document.documentElement;
        const scrolled = Math.max(
          0,
          Math.min(
            100,
            (win.scrollTop / (win.scrollHeight - win.clientHeight)) * 100,
          ),
        );
        progressBar.style.width = `${scrolled}%`;
        backToTopBtn.style.setProperty("--progress", scrolled.toFixed(2));
        backToTopValue.textContent = `${Math.round(scrolled)}%`;
        backToTopBtn.classList.toggle("show", win.scrollTop > 220);
      };
      document.addEventListener("scroll", updateProgress, { passive: true });
      backToTopBtn.addEventListener("click", () => {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });
      updateProgress();

      const revealTargets = document.querySelectorAll(
        ".hero-box, .trust, .section-head, .service, .info-wrap, .panel, .process, .stats, .pricing, .testimonials, .expert, .blog, .news, .mk-footer",
      );
      revealTargets.forEach((el) => el.classList.add("reveal"));

      const counterEls = document.querySelectorAll("[data-counter]");
      const animateCounter = (el) => {
        const target = Number(el.dataset.counter || 0);
        const suffix = el.dataset.suffix || "";
        const start = 0;
        const duration = 1100;
        const startTime = performance.now();
        const step = (now) => {
          const progress = Math.min((now - startTime) / duration, 1);
          const value = Math.floor(start + (target - start) * progress);
          el.textContent = `${value}${suffix}`;
          if (progress < 1) requestAnimationFrame(step);
        };
        requestAnimationFrame(step);
      };

      const io = new IntersectionObserver(
        (entries) => {
          entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            entry.target.classList.add("show");
            if (entry.target.classList.contains("info-wrap")) {
              document.querySelectorAll(".bar-fill").forEach((bar) => {
                bar.style.width = bar.dataset.width || "0";
              });
              const donut = document.getElementById("convDonut");
              const value = Number(donut.dataset.value || 0);
              donut.style.background = `conic-gradient(var(--ind) ${value * 3.6}deg, #c7d2fe ${value * 3.6}deg 313deg, #e5e7eb 313deg)`;
            }
            entry.target.querySelectorAll("[data-counter]").forEach((el) => {
              if (!el.dataset.done) {
                el.dataset.done = "1";
                animateCounter(el);
              }
            });
            io.unobserve(entry.target);
          });
        },
        { threshold: 0.18 },
      );
      revealTargets.forEach((el) => io.observe(el));
    </script>
  </body>
</html>
