@extends('layouts.app')

@section('title', 'Blogs - Dentistree Dental & Implant Studio – Ghatkopar, Mumbai')

@section('content')

<!-- ── FEATURED BLOG ─────────────────────────── -->
<section class="whyus-bg">
  <div class="container">
    <div class="center">
      <div class="sec-label">Featured Article</div>
      <h2 class="sec-title">Latest Dental Insights</h2>
      <p class="sec-sub">Expert advice from Dr. Omprakash Gajre with 21+ years of experience</p>
      <div class="divider"></div>
    </div>
    
    <div class="featured-blog-container">
      <div class="featured-blog-card">
        <div class="featured-blog-image">
          <div class="blog-image-placeholder">
            <i class="fas fa-tooth"></i>
          </div>
          <div class="blog-category">Dental Implants</div>
        </div>
        <div class="featured-blog-content">
          <div class="blog-meta">
            <span class="blog-date">March 25, 2026</span>
            <span class="blog-author">Dr. Omprakash Gajre</span>
            <span class="blog-read-time">5 min read</span>
          </div>
          <h3>The Complete Guide to Dental Implants: Everything You Need to Know</h3>
          <p class="blog-excerpt">
            Dental implants have revolutionized tooth replacement, offering a permanent solution that looks, feels, and functions like natural teeth. In this comprehensive guide, Dr. Omprakash Gajre shares his 21+ years of experience with premium dental implants.
          </p>
          <div class="blog-highlights">
            <div class="highlight-item">
              <i class="fas fa-check-circle"></i>
              <span>99% Success Rate with Premium Implants</span>
            </div>
            <div class="highlight-item">
              <i class="fas fa-check-circle"></i>
              <span>Lifetime Warranty Available</span>
            </div>
            <div class="highlight-item">
              <i class="fas fa-check-circle"></i>
              <span>Same Day Loading Options</span>
            </div>
          </div>
          <a href="#" class="read-more-btn">
            Read Full Article
            <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ── BLOG CATEGORIES ───────────────────────── -->
<section class="services-bg">
  <div class="container">
    <div class="center">
      <div class="sec-label">Browse Topics</div>
      <h2 class="sec-title">Dental Care Categories</h2>
      <p class="sec-sub">Find articles specific to your dental needs</p>
      <div class="divider"></div>
    </div>
    
    <div class="blog-categories-grid">
      <div class="category-card">
        <div class="category-icon">
          <i class="fas fa-tooth"></i>
        </div>
        <h4>Dental Implants</h4>
        <p>Learn about permanent tooth replacement solutions</p>
        <span class="category-count">8 Articles</span>
      </div>
      
      <div class="category-card">
        <div class="category-icon">
          <i class="fas fa-magic"></i>
        </div>
        <h4>Cosmetic Dentistry</h4>
        <p>Discover smile makeovers and aesthetic treatments</p>
        <span class="category-count">12 Articles</span>
      </div>
      
      <div class="category-card">
        <div class="category-icon">
          <i class="fas fa-procedures"></i>
        </div>
        <h4>Root Canal</h4>
        <p>Understanding painless root canal treatments</p>
        <span class="category-count">6 Articles</span>
      </div>
      
      <div class="category-card">
        <div class="category-icon">
          <i class="fas fa-sparkles"></i>
        </div>
        <h4>Oral Hygiene</h4>
        <p>Tips for maintaining perfect oral health</p>
        <span class="category-count">15 Articles</span>
      </div>
      
      <div class="category-card">
        <div class="category-icon">
          <i class="fas fa-child"></i>
        </div>
        <h4>Pediatric Dentistry</h4>
        <p>Dental care tips for children and teens</p>
        <span class="category-count">9 Articles</span>
      </div>
      
      <div class="category-card">
        <div class="category-icon">
          <i class="fas fa-shield-virus"></i>
        </div>
        <h4>Preventive Care</h4>
        <p>How to prevent dental problems before they start</p>
        <span class="category-count">11 Articles</span>
      </div>
    </div>
  </div>
</section>

<!-- ── RECENT BLOGS ─────────────────────────── -->
<section class="whyus-bg">
  <div class="container">
    <div class="center">
      <div class="sec-label">Latest Articles</div>
      <h2 class="sec-title">Recent Blog Posts</h2>
      <p class="sec-sub">Fresh insights and dental care tips from our experts</p>
      <div class="divider"></div>
    </div>
    
    <div class="recent-blogs-grid">
      <article class="blog-card">
        <div class="blog-card-image">
          <div class="blog-image-placeholder small">
            <i class="fas fa-teeth"></i>
          </div>
          <div class="blog-category small">Orthodontics</div>
        </div>
        <div class="blog-card-content">
          <div class="blog-meta">
            <span class="blog-date">March 20, 2026</span>
            <span class="blog-author">Dr. Omprakash Gajre</span>
          </div>
          <h4>Braces vs Clear Aligners: Which is Right for You?</h4>
          <p class="blog-excerpt">
            Choosing between traditional braces and modern clear aligners depends on your specific needs, lifestyle, and budget...
          </p>
          <a href="#" class="blog-read-link">
            Read More <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </article>
      
      <article class="blog-card">
        <div class="blog-card-image">
          <div class="blog-image-placeholder small">
            <i class="fas fa-teeth-open"></i>
          </div>
          <div class="blog-category small">Preventive Care</div>
        </div>
        <div class="blog-card-content">
          <div class="blog-meta">
            <span class="blog-date">March 15, 2026</span>
            <span class="blog-author">Gayatri O. Gajre</span>
          </div>
          <h4>10 Signs You Need a Dental Check-up Immediately</h4>
          <p class="blog-excerpt">
            Don't ignore these warning signs that indicate you need professional dental care right away...
          </p>
          <a href="#" class="blog-read-link">
            Read More <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </article>
      
      <article class="blog-card">
        <div class="blog-card-image">
          <div class="blog-image-placeholder small">
            <i class="fas fa-sparkles"></i>
          </div>
          <div class="blog-category small">Cosmetic Dentistry</div>
        </div>
        <div class="blog-card-content">
          <div class="blog-meta">
            <span class="blog-date">March 10, 2026</span>
            <span class="blog-author">Dr. Omprakash Gajre</span>
          </div>
          <h4>Hollywood Smile: The Complete Guide to Teeth Whitening</h4>
          <p class="blog-excerpt">
            Achieve a dazzling white smile with professional teeth whitening treatments that are safe and effective...
          </p>
          <a href="#" class="blog-read-link">
            Read More <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </article>
      
      <article class="blog-card">
        <div class="blog-card-image">
          <div class="blog-image-placeholder small">
            <i class="fas fa-child"></i>
          </div>
          <div class="blog-category small">Pediatric Dentistry</div>
        </div>
        <div class="blog-card-content">
          <div class="blog-meta">
            <span class="blog-date">March 5, 2026</span>
            <span class="blog-author">Gayatri O. Gajre</span>
          </div>
          <h4>First Dental Visit: When Should Your Child See a Dentist?</h4>
          <p class="blog-excerpt">
            The ideal time for your child's first dental visit and how to make it a positive experience...
          </p>
          <a href="#" class="blog-read-link">
            Read More <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </article>
      
      <article class="blog-card">
        <div class="blog-card-image">
          <div class="blog-image-placeholder small">
            <i class="fas fa-procedures"></i>
          </div>
          <div class="blog-category small">Root Canal</div>
        </div>
        <div class="blog-card-content">
          <div class="blog-meta">
            <span class="blog-date">February 28, 2026</span>
            <span class="blog-author">Dr. Omprakash Gajre</span>
          </div>
          <h4>Painless Root Canal: Myths vs Reality</h4>
          <p class="blog-excerpt">
            Modern root canal treatments are virtually painless. Let's debunk common myths about this life-saving procedure...
          </p>
          <a href="#" class="blog-read-link">
            Read More <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </article>
      
      <article class="blog-card">
        <div class="blog-card-image">
          <div class="blog-image-placeholder small">
            <i class="fas fa-camera"></i>
          </div>
          <div class="blog-category small">Technology</div>
        </div>
        <div class="blog-card-content">
          <div class="blog-meta">
            <span class="blog-date">February 20, 2026</span>
            <span class="blog-author">Dr. Omprakash Gajre</span>
          </div>
          <h4>Digital Scanning: The Future of Dental Impressions</h4>
          <p class="blog-excerpt">
            Say goodbye to messy impressions with advanced 3D digital scanning technology...
          </p>
          <a href="#" class="blog-read-link">
            Read More <i class="fas fa-arrow-right"></i>
          </a>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- ── NEWSLETTER ─────────────────────────── -->
<section class="services-bg">
  <div class="container">
    <div class="newsletter-container">
      <div class="newsletter-content">
        <div class="newsletter-icon">
          <i class="fas fa-envelope"></i>
        </div>
        <h3>Stay Updated with Dental Tips</h3>
        <p>Subscribe to our newsletter for the latest dental care advice, treatment updates, and exclusive offers from Dentistree Dental & Implant Studio.</p>
        <form class="newsletter-form">
          <div class="newsletter-input-group">
            <input type="email" placeholder="Enter your email address" required>
            <button type="submit" class="newsletter-btn">
              <i class="fas fa-paper-plane"></i>
              Subscribe
            </button>
          </div>
        </form>
        <p class="newsletter-note" id="newsletterNote">
          <i class="fas fa-lock"></i>
          We respect your privacy. Unsubscribe at any time.
        </p>
      </div>
    </div>
  </div>
</section>

<script>
document.querySelector('.newsletter-form')?.addEventListener('submit', function(e) {
  e.preventDefault();
  const note = document.getElementById('newsletterNote');
  if (note) {
    note.textContent = 'Thank you for your interest! For dental updates or appointments, please use our Contact page.';
  }
  this.reset();
});
</script>

@endsection
