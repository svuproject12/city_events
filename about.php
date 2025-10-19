<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>عن الدليل </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="assets/css/styles.css" rel="stylesheet">
</head>
<body>
    <?php include __DIR__ . '/includes/header.php'; ?>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="about-container">
                    <!-- About page header -->
                    <div class="about-header text-center">
                        <h1 class="mb-3"><i class="fas fa-info-circle me-2"></i>عن دليل فعاليات المدينة</h1>
                        <p class="mb-0">نحن نربط المجتمع بالفعاليات المميزة في مدينتنا</p>
                    </div>
                    
                    <div class="row p-4">
                        <!-- Mission, vision, and values section -->
                        <div class="col-lg-8">
                            <div class="about-section mb-5">
                                <h2 class="mb-4"><i class="fas fa-bullseye me-2 text-primary"></i>هدفنا ورؤيتنا</h2>
                                
                                <div class="vision-card mb-4">
                                    <h4><i class="fas fa-eye me-2"></i>رؤيتنا</h4>
                                    <p>أن نكون المنصة الأولى والأكثر موثوقية في ربط المجتمع المحلي بالفعاليات والأنشطة الثقافية والترفيهية والتعليمية في مدينتنا.</p>
                                </div>
                                
                                <div class="mission-card mb-4">
                                    <h4><i class="fas fa-target me-2"></i>مهمتنا</h4>
                                    <p>تسهيل الوصول إلى المعلومات الدقيقة والحديثة عن جميع الفعاليات في المدينة، وخلق مجتمع تفاعلي يشارك في بناء ثقافة الفعاليات المحلية.</p>
                                </div>
                                
                                <div class="values-card">
                                    <h4><i class="fas fa-heart me-2"></i>قيمنا</h4>
                                    <ul class="values-list">
                                        <li><i class="fas fa-check-circle me-2"></i>الدقة والموثوقية في المعلومات</li>
                                        <li><i class="fas fa-check-circle me-2"></i>الشمولية والتنوع في الفعاليات</li>
                                        <li><i class="fas fa-check-circle me-2"></i>سهولة الاستخدام والوصول</li>
                                        <li><i class="fas fa-check-circle me-2"></i>تقديم صورة جميلة عن المدينة</li>
                                        <li><i class="fas fa-check-circle me-2"></i>التأكيد على قيم الحفاظ على الضابط البيئي في مدينتنا دمشق</li>
                                        <li><i class="fas fa-check-circle me-2"></i>دعم المجتمع المحلي</li>
                                    </ul>
                                </div>
                            </div>
                            
                            <!-- Event submission policies section -->
                            <div class="policies-section">
                                <h2 class="mb-4"><i class="fas fa-clipboard-list me-2 text-primary"></i>سياسات تقديم الفعاليات</h2>
                                
                                <div class="policy-card mb-3">
                                    <h5><i class="fas fa-shield-alt me-2"></i>معايير القبول</h5>
                                    <p>يجب أن تكون الفعالية قانونية ومتوافقة مع القيم المجتمعية، وتقدم قيمة حقيقية للمجتمع المحلي.</p>
                                </div>
                                
                                <div class="policy-card mb-3">
                                    <h5><i class="fas fa-calendar-check me-2"></i>مدة النشر</h5>
                                    <p>يتم نشر الفعاليات قبل أسبوعين على الأقل من تاريخ الحدث لضمان وصول المعلومات للمستفيدين.</p>
                                </div>
                                
                                <div class="policy-card mb-3">
                                    <h5><i class="fas fa-edit me-2"></i>التحديثات</h5>
                                    <p>يجب على المنظمين إبلاغنا بأي تغييرات في تفاصيل الفعالية في أقرب وقت ممكن.</p>
                                </div>
                                
                                <div class="policy-card">
                                    <h5><i class="fas fa-ban me-2"></i>المحتوى المحظور</h5>
                                    <p>لا نسمح بنشر فعاليات تحتوي على محتوى مسيء أو مخالف للقوانين المحلية والدولية.</p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Team and partners section -->
                        <div class="col-lg-4">
                            <h2 class="mb-4"><i class="fas fa-users me-2 text-primary"></i>فريق العمل</h2>
                            
                            <div class="team-member-card mb-3">

                                <div class="member-info">
                                    <h5>بلال ادريس</h5>
                                    <p class="role">مدير المشروع</p>
                                    <p class="description">خبرة 4 سنوات في إدارة الفعاليات الثقافية</p>
                                </div>
                            </div>
                            
                            <div class="team-member-card mb-3">

                                <div class="member-info">
                                    <h5>ربا فايز صقر</h5>
                                    <p class="role">منسقة المحتوى</p>
                                    <p class="description">متخصصة في التخطيط والتنظيم</p>
                                </div>
                            </div>
                            
                            <div class="team-member-card mb-3">

                                <div class="member-info">
                                    <h5>هدى سهيل فوال</h5>
                                    <p class="role">مطور التقنية</p>
                                    <p class="description">خبير في تطوير المنصات الرقمية</p>
                                </div>
                            </div>
                            
                            <div class="team-member-card mb-3">

                                <div class="member-info">
                                    <h5>راما مفيد بعيون</h5>
                                    <p class="role">مديرة التسويق</p>
                                    <p class="description">خبرة في التسويق الرقمي والمجتمعي</p>
                                </div>
                            </div>

                            <div class="team-member-card mb-3">

                                <div class="member-info">
                                    <h5>ايهاب علوزي</h5>
                                    <p class="role">مصممة جرافيك</p>
                                    <p class="description">متخصصة في التصميم الإبداعي والمرئي</p>
                                </div>
                            </div>
                            
                            
                            <!-- Partners section -->
                            <div class="partners-section mt-5">
                                <h3 class="mb-4"><i class="fas fa-handshake me-2 text-primary"></i>شركاؤنا</h3>
                                
                                <div class="partner-card mb-3">
                                    <div class="partner-logo">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div class="partner-info">
                                        <h5>بلدية المدينة</h5>
                                        <p>الشريك الرسمي للفعاليات العامة</p>
                                    </div>
                                </div>
                                
                                <div class="partner-card mb-3">
                                    <div class="partner-logo">
                                        <i class="fas fa-graduation-cap"></i>
                                    </div>
                                    <div class="partner-info">
                                        <h5>جامعة المدينة</h5>
                                        <p>دعم الفعاليات التعليمية والثقافية</p>
                                    </div>
                                </div>
                                
                                <div class="partner-card">
                                    <div class="partner-logo">
                                        <i class="fas fa-theater-masks"></i>
                                    </div>
                                    <div class="partner-info">
                                        <h5>مركز الثقافة</h5>
                                        <p>تنظيم الفعاليات الفنية والثقافية</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
