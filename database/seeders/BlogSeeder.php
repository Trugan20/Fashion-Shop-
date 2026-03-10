<?php

namespace Database\Seeders;

use App\Models\Blog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BlogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Delete existing blogs
        Blog::truncate();
        
        // Get first user or create one if none exists
        $user = User::first();
        
        if (!$user) {
            $user = User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
                'is_active' => true,
            ]);
        }

        $blogs = [
            [
                'title' => 'Xu hướng thời trang mùa hè 2025: Những điều bạn cần biết',
                'featured_image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=600&fit=crop',
                'content' => 'Mùa hè 2025 đang đến gần và với nó là những xu hướng thời trang mới mẻ, độc đáo. Trong bài viết này, chúng tôi sẽ giới thiệu đến bạn những xu hướng nổi bật nhất trong mùa hè năm nay.

**1. Màu sắc tươi sáng và năng động**

Mùa hè 2025 chứng kiến sự trở lại của những màu sắc tươi sáng và năng động. Các tone màu như vàng chanh, hồng phấn, xanh mint và cam san hô sẽ là những lựa chọn hàng đầu. Những màu này không chỉ giúp bạn nổi bật mà còn tạo cảm giác tươi mát, trẻ trung.

**2. Chất liệu thoáng mát**

Với thời tiết nóng bức của mùa hè, việc lựa chọn chất liệu vải là vô cùng quan trọng. Các loại vải như cotton, linen, và bamboo sẽ là lựa chọn lý tưởng. Những chất liệu này có khả năng thấm hút mồ hôi tốt, giúp bạn cảm thấy thoải mái suốt cả ngày.

**3. Phong cách minimalism**

Phong cách tối giản vẫn tiếp tục thống trị trong mùa hè 2025. Những bộ trang phục đơn giản, thanh lịch với đường cắt sạch sẽ và màu sắc trung tính sẽ giúp bạn tạo nên một phong cách thời trang hiện đại và sang trọng.

**4. Phụ kiện statement**

Đừng quên những phụ kiện làm điểm nhấn cho bộ trang phục của bạn. Túi xách lớn, kính mát oversize, và giày sneaker màu sắc sẽ là những item không thể thiếu trong tủ đồ mùa hè của bạn.

Hãy sẵn sàng để đón chào mùa hè 2025 với phong cách thời trang mới nhất!',
                'excerpt' => 'Khám phá những xu hướng thời trang mùa hè 2025 với màu sắc tươi sáng, chất liệu thoáng mát và phong cách minimalism đang thịnh hành.',
                'is_published' => true,
                'views_count' => rand(50, 500),
                'meta_title' => 'Xu hướng thời trang mùa hè 2025',
                'meta_description' => 'Tổng hợp những xu hướng thời trang mùa hè 2025 mới nhất, từ màu sắc, chất liệu đến phong cách.',
            ],
            [
                'title' => 'Cách mix & match trang phục công sở chuyên nghiệp',
                'featured_image' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=800&h=600&fit=crop',
                'content' => 'Trang phục công sở không chỉ là vấn đề về thời trang mà còn thể hiện sự chuyên nghiệp và tự tin của bạn. Dưới đây là những bí quyết để bạn có thể mix & match trang phục công sở một cách hoàn hảo.

**1. Tủ đồ cơ bản**

Một tủ đồ công sở hoàn chỉnh nên bao gồm:
- Áo sơ mi trắng và xanh navy (2-3 chiếc)
- Quần tây đen và xám (2 chiếc)
- Áo blazer/blazer (1-2 chiếc)
- Váy công sở (2-3 chiếc)
- Giày cao gót và giày bệt (mỗi loại 1 đôi)

**2. Quy tắc màu sắc**

Khi mix & match trang phục công sở, hãy tuân theo quy tắc 3 màu: một màu chủ đạo, một màu phụ và một màu nhấn. Màu trung tính như đen, trắng, xám, và navy là những lựa chọn an toàn và chuyên nghiệp.

**3. Chất liệu và form dáng**

Chọn những trang phục có form dáng vừa vặn, không quá rộng cũng không quá chật. Chất liệu vải nên có độ co giãn nhẹ để tạo sự thoải mái khi làm việc. Tránh những chất liệu quá mỏng hoặc quá dày.

**4. Phụ kiện tinh tế**

Phụ kiện đóng vai trò quan trọng trong trang phục công sở. Một chiếc đồng hồ đơn giản, một chiếc túi xách công sở, hoặc một chiếc khăn quàng cổ có thể nâng tầm bộ trang phục của bạn lên một mức độ mới.

**5. Giữ gìn và bảo quản**

Để trang phục công sở luôn đẹp và bền, hãy chú ý đến việc giặt ủi và bảo quản đúng cách. Treo quần áo ngay sau khi mặc, giặt với nước lạnh và phơi trong bóng râm.

Với những bí quyết trên, bạn sẽ luôn tự tin và chuyên nghiệp trong môi trường công sở!',
                'excerpt' => 'Bí quyết mix & match trang phục công sở chuyên nghiệp, từ tủ đồ cơ bản đến quy tắc màu sắc và phụ kiện.',
                'is_published' => true,
                'views_count' => rand(30, 400),
                'meta_title' => 'Cách mix & match trang phục công sở',
                'meta_description' => 'Hướng dẫn chi tiết cách mix & match trang phục công sở chuyên nghiệp và thanh lịch.',
            ],
            [
                'title' => 'Bảo quản quần áo đúng cách để giữ được lâu',
                'featured_image' => 'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=800&h=600&fit=crop',
                'content' => 'Việc bảo quản quần áo đúng cách không chỉ giúp chúng giữ được độ mới và đẹp lâu hơn mà còn tiết kiệm chi phí mua sắm. Dưới đây là những mẹo bảo quản quần áo hiệu quả.

**1. Phân loại trước khi giặt**

Trước khi giặt, hãy phân loại quần áo theo:
- Màu sắc (sáng/tối)
- Chất liệu (cotton, silk, denim, v.v.)
- Mức độ bẩn

Điều này giúp tránh phai màu và bảo vệ chất liệu vải.

**2. Đọc nhãn mác**

Mỗi loại quần áo đều có nhãn mác hướng dẫn cách giặt. Hãy đọc kỹ và tuân theo hướng dẫn để tránh làm hỏng quần áo. Một số loại vải như silk, wool cần giặt khô hoặc giặt tay.

**3. Nhiệt độ nước phù hợp**

- Nước lạnh (30°C): Cho quần áo màu tối, dễ phai màu
- Nước ấm (40°C): Cho quần áo màu sáng, cotton thông thường
- Nước nóng (60°C): Chỉ cho quần áo trắng, khăn tắm, vỏ gối

**4. Cách phơi và treo**

- Treo quần áo ngay sau khi giặt để tránh nhăn
- Phơi trong bóng râm để tránh phai màu
- Treo áo sơ mi, áo khoác trên móc
- Gấp quần tây, jeans và đồ lót

**5. Bảo quản trong tủ**

- Sử dụng hộp gỗ tuyết tùng cho áo len để chống mối mọt
- Treo quần áo trên móc gỗ thay vì móc nhựa
- Để quần áo "thở" bằng cách không nhét quá đầy tủ
- Sử dụng túi bảo vệ cho quần áo mùa đông

**6. Xử lý vết bẩn ngay lập tức**

Khi quần áo bị dính vết bẩn, hãy xử lý ngay bằng cách:
- Thấm nhẹ (không chà xát) bằng khăn ướt
- Sử dụng chất tẩy phù hợp với loại vải
- Giặt ngay sau khi xử lý vết bẩn

**7. Bảo quản giày dép**

- Để giày khô hoàn toàn trước khi cất
- Sử dụng form giày để giữ form
- Bảo quản trong hộp hoặc túi riêng
- Vệ sinh định kỳ

Với những mẹo trên, quần áo của bạn sẽ luôn mới và bền đẹp!',
                'excerpt' => 'Mẹo bảo quản quần áo đúng cách để giữ được độ mới và đẹp lâu, từ cách giặt đến cách cất trữ.',
                'is_published' => true,
                'views_count' => rand(40, 350),
                'meta_title' => 'Cách bảo quản quần áo đúng cách',
                'meta_description' => 'Hướng dẫn chi tiết cách bảo quản quần áo để giữ được lâu và luôn như mới.',
            ],
            [
                'title' => 'Phong cách thời trang streetwear cho giới trẻ',
                'featured_image' => 'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=800&h=600&fit=crop',
                'content' => 'Streetwear đã trở thành một phong cách thời trang phổ biến trong giới trẻ hiện nay. Với sự kết hợp giữa sự thoải mái và tính thời trang, streetwear mang đến một phong cách độc đáo và cá tính.

**1. Nền tảng của streetwear**

Streetwear bắt nguồn từ văn hóa skateboard và hip-hop vào những năm 1980-1990. Ngày nay, nó đã phát triển thành một phong cách thời trang toàn cầu với sự ảnh hưởng từ nhiều nền văn hóa khác nhau.

**2. Những item không thể thiếu**

- **Áo hoodie/áo nỉ**: Item cơ bản nhất của streetwear
- **Quần jogger/athletic pants**: Thoải mái và năng động
- **Giày sneaker**: Từ các thương hiệu như Nike, Adidas, Converse
- **Mũ snapback/beanie**: Tạo điểm nhấn cho bộ trang phục
- **Túi đeo chéo**: Vừa tiện lợi vừa thời trang

**3. Màu sắc và họa tiết**

Streetwear thường sử dụng màu sắc trung tính như đen, trắng, xám, và các tone màu đất. Họa tiết logo, graphic, và slogan cũng là đặc trưng của phong cách này.

**4. Layering (phối nhiều lớp)**

Một trong những kỹ thuật quan trọng của streetwear là layering - mặc nhiều lớp áo. Ví dụ: áo thun + áo hoodie + áo khoác, tạo nên một bộ trang phục có chiều sâu và thú vị.

**5. Mix high-end và low-end**

Streetwear cho phép bạn mix các item đắt tiền với những item giá rẻ. Một chiếc áo thun đơn giản có thể được kết hợp với một đôi giày sneaker đắt tiền.

**6. Thương hiệu nổi tiếng**

Một số thương hiệu streetwear nổi tiếng:
- Supreme
- Off-White
- Bape
- Stussy
- Palace

**7. Phong cách cá nhân**

Điều quan trọng nhất trong streetwear là thể hiện cá tính của bạn. Đừng ngại thử nghiệm và tạo ra phong cách riêng của mình!

Hãy tự tin thể hiện phong cách streetwear của bạn!',
                'excerpt' => 'Khám phá phong cách thời trang streetwear cho giới trẻ, từ những item cơ bản đến cách mix & match độc đáo.',
                'is_published' => true,
                'views_count' => rand(60, 600),
                'meta_title' => 'Phong cách streetwear cho giới trẻ',
                'meta_description' => 'Hướng dẫn về phong cách thời trang streetwear, từ item cơ bản đến cách phối đồ.',
            ],
            [
                'title' => 'Chọn size quần áo online: Bí quyết không bao giờ sai',
                'featured_image' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?w=800&h=600&fit=crop',
                'content' => 'Mua sắm quần áo online đã trở nên phổ biến, nhưng việc chọn size đúng luôn là thách thức. Dưới đây là những bí quyết giúp bạn chọn size quần áo online chính xác.

**1. Đo cơ thể của bạn**

Trước khi mua, hãy đo các số đo cơ bản:
- Vòng ngực (đo quanh phần rộng nhất)
- Vòng eo (đo quanh phần nhỏ nhất)
- Vòng hông (đo quanh phần rộng nhất)
- Chiều dài tay áo
- Chiều dài quần (từ eo đến mắt cá chân)

**2. So sánh với bảng size**

Mỗi website thường có bảng size guide riêng. Hãy so sánh số đo của bạn với bảng size để chọn size phù hợp. Lưu ý rằng size có thể khác nhau giữa các thương hiệu.

**3. Đọc review của khách hàng**

Review của khách hàng là nguồn thông tin quý giá. Họ thường chia sẻ về:
- Size họ mua và số đo của họ
- Đánh giá về độ vừa vặn
- Gợi ý về việc nên size up hay size down

**4. Xem hình ảnh sản phẩm**

Hình ảnh sản phẩm có thể cho bạn biết về:
- Form dáng (oversized, slim fit, regular fit)
- Độ dài và độ rộng
- Chất liệu (có thể ảnh hưởng đến độ vừa vặn)

**5. Lưu ý về chất liệu**

- Vải co giãn: Có thể chọn size nhỏ hơn một chút
- Vải không co giãn: Nên chọn size vừa hoặc lớn hơn
- Vải có thể co lại sau khi giặt: Nên chọn size lớn hơn

**6. Chính sách đổi trả**

Trước khi mua, hãy kiểm tra chính sách đổi trả của website. Một số nơi cho phép đổi size miễn phí, điều này giúp bạn yên tâm hơn khi mua sắm.

**7. Mua nhiều size (nếu có thể)**

Nếu không chắc chắn, bạn có thể mua 2 size và trả lại size không vừa. Tuy nhiên, hãy đảm bảo website có chính sách đổi trả tốt.

**8. Ghi nhớ size của các thương hiệu**

Mỗi thương hiệu có hệ thống size khác nhau. Hãy ghi nhớ size của bạn ở mỗi thương hiệu để lần sau mua nhanh hơn.

Với những bí quyết trên, việc mua sắm online sẽ trở nên dễ dàng và chính xác hơn!',
                'excerpt' => 'Bí quyết chọn size quần áo online chính xác, từ cách đo cơ thể đến đọc review và so sánh bảng size.',
                'is_published' => true,
                'views_count' => rand(80, 700),
                'meta_title' => 'Cách chọn size quần áo online',
                'meta_description' => 'Hướng dẫn chi tiết cách chọn size quần áo online để không bao giờ mua sai size.',
            ],
            [
                'title' => 'Thời trang bền vững: Xu hướng tương lai',
                'featured_image' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=800&h=600&fit=crop',
                'content' => 'Thời trang bền vững (sustainable fashion) đang trở thành xu hướng quan trọng trong ngành công nghiệp thời trang. Đây không chỉ là một trend mà còn là trách nhiệm của mỗi chúng ta đối với môi trường.

**1. Thời trang bền vững là gì?**

Thời trang bền vững là việc sản xuất và tiêu dùng quần áo một cách có trách nhiệm với môi trường và xã hội. Nó bao gồm:
- Sử dụng chất liệu thân thiện với môi trường
- Quy trình sản xuất bền vững
- Điều kiện làm việc công bằng cho công nhân
- Giảm thiểu chất thải

**2. Chất liệu bền vững**

- **Organic cotton**: Cotton được trồng không sử dụng thuốc trừ sâu
- **Bamboo**: Phát triển nhanh, không cần thuốc trừ sâu
- **Tencel/Lyocell**: Được làm từ gỗ, có thể tái chế
- **Recycled polyester**: Tái chế từ chai nhựa
- **Hemp**: Bền và thân thiện với môi trường

**3. Thương hiệu thời trang bền vững**

Một số thương hiệu nổi tiếng về thời trang bền vững:
- Patagonia
- Everlane
- Reformation
- Stella McCartney
- Eileen Fisher

**4. Cách thực hành thời trang bền vững**

- **Mua ít, mua tốt**: Đầu tư vào những món đồ chất lượng thay vì mua nhiều đồ rẻ
- **Mua đồ second-hand**: Tái sử dụng quần áo cũ
- **Chăm sóc quần áo**: Giữ quần áo lâu hơn bằng cách bảo quản tốt
- **Tái chế**: Quyên góp hoặc tái chế quần áo cũ
- **Hỗ trợ thương hiệu bền vững**: Mua từ các thương hiệu có cam kết về môi trường

**5. Fast Fashion vs Slow Fashion**

- **Fast Fashion**: Sản xuất nhanh, giá rẻ, nhưng gây hại môi trường
- **Slow Fashion**: Chất lượng cao, bền vững, giá cao hơn nhưng tốt cho môi trường

**6. Tác động tích cực**

Thời trang bền vững mang lại nhiều lợi ích:
- Giảm thiểu chất thải và ô nhiễm
- Bảo vệ tài nguyên thiên nhiên
- Cải thiện điều kiện làm việc
- Tạo ra những sản phẩm chất lượng cao hơn

**7. Bắt đầu từ hôm nay**

Bạn có thể bắt đầu thực hành thời trang bền vững ngay hôm nay bằng cách:
- Mua ít hơn, chọn lọc hơn
- Ưu tiên chất lượng thay vì số lượng
- Hỗ trợ các thương hiệu có cam kết bền vững
- Tái sử dụng và tái chế quần áo

Hãy cùng nhau xây dựng một tương lai thời trang bền vững!',
                'excerpt' => 'Tìm hiểu về thời trang bền vững - xu hướng tương lai của ngành thời trang, từ chất liệu đến cách thực hành.',
                'is_published' => true,
                'views_count' => rand(70, 550),
                'meta_title' => 'Thời trang bền vững: Xu hướng tương lai',
                'meta_description' => 'Khám phá về thời trang bền vững và cách thực hành để bảo vệ môi trường.',
            ],
            [
                'title' => 'Phụ kiện thời trang: Điểm nhấn hoàn hảo cho bộ trang phục',
                'featured_image' => 'https://images.unsplash.com/photo-1594633312681-425c7b97ccd1?w=800&h=600&fit=crop',
                'content' => 'Phụ kiện đóng vai trò quan trọng trong việc hoàn thiện một bộ trang phục. Chúng có thể biến một bộ đồ đơn giản thành một outfit nổi bật và cá tính.

**1. Túi xách**

Túi xách là phụ kiện không thể thiếu:
- **Túi tote**: Cho phong cách casual, đi chợ, đi học
- **Túi crossbody**: Tiện lợi cho đi dạo, shopping
- **Túi clutch**: Cho các dịp đặc biệt, party
- **Túi backpack**: Cho phong cách trẻ trung, năng động

**2. Giày dép**

Giày dép có thể thay đổi hoàn toàn phong cách:
- **Giày sneaker**: Thoải mái, trẻ trung, phù hợp mọi dịp
- **Giày cao gót**: Thanh lịch, chuyên nghiệp, cho công sở
- **Giày bệt**: Thoải mái nhưng vẫn thời trang
- **Boots**: Cho mùa đông, phong cách edgy

**3. Đồng hồ**

Đồng hồ không chỉ để xem giờ mà còn là phụ kiện thời trang:
- Đồng hồ dây da: Thanh lịch, chuyên nghiệp
- Đồng hồ thể thao: Năng động, trẻ trung
- Đồng hồ kim loại: Hiện đại, sang trọng

**4. Trang sức**

Trang sức thêm điểm nhấn cho bộ trang phục:
- **Dây chuyền**: Tạo điểm nhấn ở cổ
- **Vòng tay**: Thêm chi tiết cho cổ tay
- **Bông tai**: Tôn lên khuôn mặt
- **Nhẫn**: Tinh tế và sang trọng

**5. Mũ và nón**

- **Mũ snapback**: Cho phong cách streetwear
- **Mũ bucket hat**: Trẻ trung, năng động
- **Nón rộng vành**: Bảo vệ da và thời trang
- **Beanie**: Cho mùa đông, phong cách casual

**6. Kính mát**

Kính mát không chỉ bảo vệ mắt mà còn là phụ kiện thời trang:
- Kính aviator: Cổ điển, nam tính
- Kính wayfarer: Cổ điển, phổ biến
- Kính cat-eye: Nữ tính, quyến rũ
- Kính oversize: Hiện đại, thời trang

**7. Khăn quàng cổ**

Khăn quàng cổ có thể:
- Giữ ấm trong mùa đông
- Tạo điểm nhấn màu sắc
- Che đi khuyết điểm ở cổ
- Thêm layer cho bộ trang phục

**8. Quy tắc phối phụ kiện**

- **Đừng quá nhiều**: Chọn 2-3 phụ kiện chính
- **Cân bằng**: Nếu có phụ kiện lớn, chọn phụ kiện nhỏ cho phần còn lại
- **Màu sắc**: Phối màu hài hòa hoặc tạo contrast
- **Phong cách**: Giữ phong cách nhất quán

**9. Phụ kiện theo dịp**

- **Công sở**: Đồng hồ, túi xách công sở, giày cao gót
- **Casual**: Sneaker, túi crossbody, mũ
- **Party**: Clutch, giày cao gót, trang sức nổi bật
- **Du lịch**: Backpack, kính mát, mũ

**10. Đầu tư vào phụ kiện chất lượng**

Phụ kiện chất lượng có thể:
- Sử dụng lâu dài
- Tăng giá trị cho bộ trang phục
- Thể hiện sự tinh tế

Hãy chọn những phụ kiện phù hợp để hoàn thiện phong cách của bạn!',
                'excerpt' => 'Khám phá vai trò của phụ kiện thời trang trong việc hoàn thiện bộ trang phục, từ túi xách đến trang sức.',
                'is_published' => true,
                'views_count' => rand(45, 450),
                'meta_title' => 'Phụ kiện thời trang: Điểm nhấn hoàn hảo',
                'meta_description' => 'Hướng dẫn về các loại phụ kiện thời trang và cách phối hợp để tạo nên outfit hoàn hảo.',
            ],
            [
                'title' => 'Thời trang nam: Từ casual đến formal',
                'featured_image' => 'https://images.unsplash.com/photo-1617137968427-85924c800a22?w=800&h=600&fit=crop',
                'content' => 'Thời trang nam ngày càng đa dạng và phong phú. Từ phong cách casual hàng ngày đến formal cho các dịp đặc biệt, có rất nhiều cách để nam giới thể hiện phong cách của mình.

**1. Phong cách Casual**

Phong cách casual là lựa chọn phổ biến cho hàng ngày:
- **Áo thun + Quần jeans**: Classic và không bao giờ lỗi thời
- **Áo polo**: Thanh lịch hơn áo thun một chút
- **Quần chinos**: Thoải mái và linh hoạt
- **Giày sneaker**: Thoải mái và thời trang

**2. Phong cách Smart Casual**

Smart casual là sự kết hợp giữa casual và formal:
- Áo sơ mi + Quần chinos/khaki
- Áo blazer + Quần jeans
- Giày loafer hoặc giày bệt da
- Phù hợp cho công sở không quá nghiêm ngặt

**3. Phong cách Business Casual**

Cho môi trường công sở:
- Áo sơ mi + Quần tây
- Áo blazer (tùy chọn)
- Giày oxford hoặc loafer
- Cà vạt (tùy chọn)

**4. Phong cách Formal**

Cho các dịp đặc biệt:
- **Suit**: Áo vest + Quần tây cùng màu
- **Áo sơ mi trắng**: Luôn là lựa chọn an toàn
- **Cà vạt**: Màu sắc phù hợp với suit
- **Giày oxford đen**: Chuyên nghiệp và thanh lịch

**5. Màu sắc cơ bản**

Tủ đồ nam nên có những màu cơ bản:
- Đen, trắng, xám
- Navy blue
- Nâu, beige
- Những màu này dễ phối và không bao giờ lỗi thời

**6. Chất liệu quan trọng**

- **Cotton**: Thoải mái, dễ giặt
- **Wool**: Ấm áp, phù hợp mùa đông
- **Linen**: Thoáng mát, cho mùa hè
- **Denim**: Bền, phong cách casual

**7. Fit là chìa khóa**

Dù là phong cách nào, fit (độ vừa vặn) luôn là yếu tố quan trọng nhất:
- Áo không quá rộng cũng không quá chật
- Quần vừa vặn ở eo và đùi
- Tay áo dài đến cổ tay
- Quần dài đến mắt cá chân

**8. Phụ kiện nam**

- **Đồng hồ**: Phụ kiện không thể thiếu
- **Ví da**: Thanh lịch và chuyên nghiệp
- **Thắt lưng**: Phù hợp với giày
- **Kính mát**: Bảo vệ và thời trang

**9. Theo mùa**

- **Mùa hè**: Áo thun, quần short, giày sneaker
- **Mùa đông**: Áo len, áo khoác, quần dài, giày boots

**10. Đầu tư vào những item cơ bản**

Một số item đáng đầu tư:
- Áo sơ mi trắng chất lượng
- Quần jeans tốt
- Giày oxford đen
- Áo blazer navy

Với những gợi ý trên, bạn sẽ luôn có phong cách phù hợp cho mọi dịp!',
                'excerpt' => 'Hướng dẫn về thời trang nam từ phong cách casual đến formal, giúp nam giới tự tin trong mọi tình huống.',
                'is_published' => true,
                'views_count' => rand(55, 500),
                'meta_title' => 'Thời trang nam: Từ casual đến formal',
                'meta_description' => 'Hướng dẫn về các phong cách thời trang nam và cách phối đồ phù hợp.',
            ],
        ];

        foreach ($blogs as $index => $blogData) {
            $blog = Blog::create([
                'user_id' => $user->id,
                'title' => $blogData['title'],
                'slug' => Str::slug($blogData['title']),
                'content' => $blogData['content'],
                'excerpt' => $blogData['excerpt'],
                'featured_image' => $blogData['featured_image'] ?? null,
                'is_published' => $blogData['is_published'],
                'views_count' => $blogData['views_count'],
                'meta_title' => $blogData['meta_title'],
                'meta_description' => $blogData['meta_description'],
                'created_at' => now()->subDays(rand(1, 30)),
                'updated_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        $this->command->info('Đã tạo ' . count($blogs) . ' blogs thành công!');
    }
}
