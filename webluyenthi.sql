-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 12, 2026 at 12:48 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `webluyenthi`
--

-- --------------------------------------------------------

--
-- Table structure for table `bai_doc_audio`
--

CREATE TABLE `bai_doc_audio` (
  `id` int(11) NOT NULL,
  `dethi_id` int(11) NOT NULL,
  `tieu_de_bai_doc` varchar(255) NOT NULL,
  `noi_dung_text` longtext DEFAULT NULL,
  `file_audio` varchar(255) DEFAULT NULL,
  `loai_thanh_phan` int(20) DEFAULT NULL,
  `file_pdf` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `bai_doc_audio`
--

INSERT INTO `bai_doc_audio` (`id`, `dethi_id`, `tieu_de_bai_doc`, `noi_dung_text`, `file_audio`, `loai_thanh_phan`, `file_pdf`) VALUES
(86, 71, 'Passage 1', 'UK Car Insurance for the over 50s\r\n\r\nIf you\'re looking for insurance that gives you the kind of policy you deserve, call for a no-obligation quote today. Independent online research has shown that 3 out of 5 over 50s could save money with UK Car insurance.\r\n\r\nNo upper age limit\r\n\r\nStatistically, older drivers have fewer accidents so we believe older drivers should be rewarded and not penalised by car insurance policies. Unlike many other car insurance companies, we do not discriminate against more mature drivers. We pride ourselves on delivering an unbiased and great value policy to our older clientele.\r\n\r\nNo extra charges for paying monthly\r\n\r\nOur policy is to give our customers a fair deal for their money. Hence, we will not charge interest if you choose to pay by monthly instalments.\r\n\r\nIf you need to make a claim\r\n\r\nShould you have to make a claim and you have comprehensive insurance cover, you will be guaranteed a courtesy car in the event of an accident. You can therefore rest assured that you will never be left high and dry without a means of transport should your vehicle need to be taken in for repair. We also cover the cost of a medical transfer service for you or any passengers if hospitalisation is required and the trip exceeds a 50-mile radius from your home. For simple breakdowns, if it is not possible to repair your vehicle by the roadside, we will collect you and your vehicle. You can claim up to £100 should you break down more than 25 miles from home to cover costs of accommodation in the event of an emergency. Home service is also included in the cost of your insurance.\r\n\r\nDon\'t delay, act today!\r\n\r\nIf you have already received a quote from us or bought a UK Car Insurance policy, thank you! If you\'re still making up your mind, why not call the UK-based team for a quote today on 0800 7893 234? Alternatively, pop into your local UK Car Insurance branch or get a quote online.\r\n\r\nRead the texts below and answer Questions 9-14.\r\nWinter Events in London\r\nA. The Art of the Brick Exhibition\r\n\r\nIt’s not improbable that you indulged a Lego habit as a child. When you see this exhibition you might wish you had kept going. Former corporate lawyer turned master of tiny bricks, Nathan Sawaya, never stopped. Returning from a tour of Asia, America and Australia, the show is headed for Brick Lane, London (where else?) for its UK debut at the Old Truman Brewery.\r\n\r\nVenue: Old Truman Brewery, Brick Lane, El 6QL\r\n\r\nB. Harry Potter Tour\r\n\r\nA walking tour for fans of J.K. Rowling\'s much-loved fictional character, Harry Potter. The tour explores film locations and inspirations for the books with props and trivia. Ten percent of proceeds go to charity. Group sizes are restricted so booking is essential. A travel card is also needed as a short tube ride is incorporated in the tour.\r\n\r\nVenue: London Bridge. Please refer to our website pottertours@london.co.uk for further details.\r\n\r\nC. Covent Garden\r\n\r\nGlittering baubles and twinkling fairylights turn the cobbled piazza into a winter wonderland. Wander amongst the street buskers and living statues and experience the lively atmosphere of the market. Even if you\'re not a fan of bric-a-brac and crafts, Covent Garden is irresistible at this time of year, tempting even the most reluctant of shoppers.\r\n\r\nEvery Saturday a live reindeer will put in an appearance to add to the festive fun. Liquid refreshments will be nearby as well as festive fare.\r\n\r\nVenue: Covent Garden Piazza\r\n\r\nD. Somerset House Skating Rink\r\nNo matter how impressive your skating skills, a trip to this 900-m2 outdoor rink is highly recommended.\r\n\r\nWith the magnificent eighteenth-century Somerset House as a stunning backdrop and a rink that is aglow with fairylights as dusk falls, this is the perfect Christmas setting. The now well-established Skate School and Penguin Club are on hand to help visitors of all ages build confidence and learn new tricks.\r\n\r\nTickets available now!\r\n\r\nAdvance bookings recommended for peak sessions during weekends.\r\n\r\nVenue: Somerset House, Strand WC2 R1LA\r\n\r\nE. Winter Sun Installation\r\n\r\nOffering up a more unorthodox form of entertainment but promising to chase away the January\r\n\r\nblues, \'Winter Sun’ is a commission undertaken by a 3-strong team of two artists and one architect. Doubling up as an event space and bar, the circular, metallic construction is covered on the outside by mini ‘suns’ that mimic the effect of natural daylight. Within, the space functions as a bar and venue for events. If the mini ‘suns’ fail to lift your spirits then step inside and cheer yourself up with a selection of warming winter drinks and enjoy the entertainment on offer.\r\n\r\nVenue: Granary Square, London NCI 4AA', '', 2, NULL),
(87, 72, 'Part 1', 'Complete the form below.\r\nWrite NO MORE THAN TWO WORDS AND/OR A NUMBER for each answer.\r\n\r\nSHORT STAY ACCOMMODATION\r\n\r\nFamily Name: Mackinlay\r\nFirst Name: ____1____\r\nCountry of Origin: ____2____\r\nDate of Arrival: ____3____\r\nNumber of Tenants: ____4____\r\nLength of Stay: 2 weeks\r\nPurpose of Visit: ____5____\r\nType of Accommodation: ____6____\r\nNumber of Bedrooms: one or two\r\nCar Parking: off-street and ____7____\r\nGeneral Area: near the beach\r\nOther Requirements: near ____8____\r\nName of Town: ____9____\r\nClient\'s Email: smac13@hotmail.com\r\nPrice Range: up to $ ____10____ a week', 'uploads/audio/1781177192_Test1 Part1.mp3', 3, NULL),
(88, 72, 'Part 2', '', 'uploads/audio/1781177430_Test1 Part1.mp3', 3, NULL),
(91, 71, 'Passage 2', 'Three dimensional films\r\nA. In the theatre of the Ambassador Hotel in Los Angeles, on the evening of 27 September 1922, a new form of film-making made its commercial debut: 3-D 1 . The film, The Power of Love , was then shown in New York City to exhibitors and press, but was subsequently not picked up for distribution and is now believed to be lost. The following three decades were a period of quiet experimentation for 3-D pioneers, as they adapted to new technologies and steadily improved the viewing experience. In 1952 the \'golden era\' of 3-D is considered to have begun with the release of Bwana Devil , and over the next several years audiences met with a string of films that used the technology. Over the following decades it waxed and waned within film-making circles, peaking in the 1970s and again in the 1990s when IMAX gained traction, but it is only in the last few years that 3-D appears to have firmly entered mainstream production.\r\n\r\nB. Released worldwide in December 2009, the fantasy film Avatar quickly became the highest-grossing film ever made, knocking Titanic from the top slot. Avatar , set in 2154 on a planet in a distant solar system, went on to become the only film to have earned US$2 billion world-wide, and is now approaching the $3 billion mark. The main reason for its runaway popularity appears to be its visual splendour; though most critics praised the film, it was mostly on account of its ground-breaking special effects. Kenneth Turan of the Los Angeles Times praised Avatar\'s \'powerful\' visual accomplishments, but suggested the dialogue was \'flat\' and the characterisations \'obvious\'. A film analyst at Exhibitor Relations has agreed, noting that Avatar has cemented the use of 3-D as a production and promotional tool for blockbuster films, rather than as a mere niche or novelty experiment. \'This is why all these 3-D venues were built\', he said. \'This is the one. The behemoth... The holy grail of 3-D has finally arrived\'.\r\n\r\nC. Those who embrace 3-D note that it spices up a trip to the cinema by adding a more active \'embodied\' layer of experience instead of the viewer passively receiving the film through eyes and ears only. A blogger on Animation Ideas writes, \'...when 3-D is done well—like in the flying scenes in Up , How to Train Your Dragon and Avatar , there is an added feeling of vertigo. If you have any fear of heights, the 3-D really adds to this element...\' Kevin Carr argues that the backlash against 3-D is similar to that which occurred against CGI 2 several years ago, and points out that CGI is now widely regarded as part of the film-maker\'s artistic toolkit. He also notes that new technology is frequently seen to be a \'gimmick\' in its early days, pointing out that many commentators slapped the first \'talkie\' films of the early 1920s with this same label.\r\n\r\nD. But not everyone greets the rise of 3-D with open arms. Some ophthalmologists point out that 3-D can have unsettling physical effects for many viewers. Dr. Michael Rosenberg, a professor at Northwestern University, has pointed out that many people go through life with minor eye disturbances—a slight muscular imbalance, for example—that does not interrupt day-to-day activities. In the experience of a 3-D movie, however, this problem can be exacerbated through the viewer trying to concentrate on unusual visual phenomena. Dr. Deborah Friedman, from the University of Rochester Medical Center, notes that the perception of depth conjured through three dimensions does not complement the angles from which we take in the world. Eyestrains, headaches and nausea are therefore a problem for around 15% of a 3-D film audience.\r\n\r\nE. Film critic Roger Ebert warns that 3-D is detrimental to good film-making. Firstly, he argues, the technology is simply unnecessary; 2-D movies are \'already\' 3-D, as far as our minds are concerned. Adding the extra dimension with technology, instead of letting our minds do the work, can actually be counter-purposeful and make the over-all effect seem clumsy and contrived. Ebert also points out that the special glasses dim the effect by soaking up light from the screen, making 3-D films a slightly duller experience than they might otherwise be. Finally, Ebert suggests that 3-D encourages film-makers to undercut drama and narrative in favour of simply piling on more gimmicks and special effects. \'Hollywood is racing headlong toward the kiddie market,\' he says, pointing to Disney\'s announcement that it will no longer make traditional films in favour of animation, franchises, and superheroes.\r\n\r\nF. Whether or not 3-D becomes a powerful force for the film-maker\'s vision and the film-going experience, or goes down in history as an over-hyped, expensive novelty, the technology certainly shows no signs of fading in the popularity stakes at the moment. Clash of the Titans , Alice in Wonderland and How to Train Your Dragon have all recently benefited at the box office due to the added sales that 3-D provides, and with Avatar\'s record set to last some time as a totem of 3-D\'s commercial possibilities, studios are not prepared to back down.\r\n\r\n*1. Three Dimensional\r\n*2. Computer Generated Imagery', '', NULL, NULL),
(92, 71, 'Passage 3', 'Does water have memory?\r\nThe practice of homeopathy was first developed by the German physician Samuel Hahnemann. During research in the 1790s, Hahnemann began experimenting with quinine, an alkaloid derived from cinchona bark that was well known at the time to have a positive effect on fever. Hahnemann started dosing himself with quinine while in a state of good health, and reported in his journals that his extremities went cold, he experienced palpitations, an \'infinite anxiety\', a trembling and weakening of the limbs, reddening cheeks and thirst—\'in short\', he concluded, \'all the symptoms of relapsing fever presented themselves successively...\' Hahnemann\'s main observation was that things which create problems for healthy people cure those problems in sick people, and this became his first principle of homeopathy: simila similibus (with help from the same). While diverging from the principle of apothecary practice at the time—which was contraria contrariis (with help from the opposite)—the efficacy of simila similibus was reaffirmed by subsequent developments in the field of vaccinations.\r\n\r\nHahnemann\'s second principle was minimal dosing—treatments should be taken in the most diluted form at which they remain effective. This negated any possible toxic effects of simila similibus . In 1988 the French immunologist Jacques Benveniste took minimal dosing to new extremes when he published a paper in the prestigious scientific journal Nature in which he suggested that very high dilutions of the anti-lgE antibody could affect human basophil granulocytes, the least common of the granulocytes that make up about 0.01% to 0.3% of white blood cells. The point of controversy, however, was that the water in Benveniste\'s test had been so diluted that any molecular evidence of the antibodies no longer existed. Water molecules, the researcher concluded, had a biologically active component that a journalist later termed \'water memory\'. A number of efforts from scientists in Britain, France and the Netherlands to duplicate Benveniste\'s research were unsuccessful, however, and to this day no peer-reviewed study under broadly accepted conditions has been able to confirm the validity of \'water memory\'.\r\n\r\nThe third principle of homeopathy is \'the single remedy\'. Exponents of this principle believe that it would be too difficult, if not impossible, to ascertain the potential effects of multiple homeopathic remedies delivered simultaneously. If it did work, they suggest, one could not know quite why it worked, turning homeopathy into an ambiguous guessing game. If it did not work, neither patient nor practitioner would know whether the ingredients were all ineffective, or whether they were only ineffective in combination with one another. Combination remedies are gaining in popularity, but classical homeopaths who rely on the single remedy approach warn these are not more potent, nor do they provide more treatment options. The availability of combination remedies, these homeopaths suggest, has been led by consumers wanting more options, not from homeopathic research indicating their efficacy.\r\n\r\nHomeopathy is an extremely contentious form of medicine, with strong assertions coming from both critics and supporters of the practice. \'Homeopathy: There\'s nothing in it\' announces the tagline to 10:23, a major British anti-homeopathy campaign. At 10.23 a.m. on 30 January 2010, over 400 supporters of the 10:23 stood outside Boots pharmacies and swallowed an entire bottle each of homeopathic pills in an attempt to raise awareness about the fact that these remedies are made of sugar and water, with no active components. This, defenders of homeopathy say, is entirely the point. Homeopathic products do not rely on ingredients that become toxic at high doses, because the water retains the \'memory\' that allows the original treatment to function.\r\n\r\nCritics also point out the fact that homeopathic preparations have no systematic design to them, making it hard to monitor whether or not a particular treatment has been efficacious. Homeopaths embrace this uncertainty. While results may be less certain, they argue, the non-toxic nature of homeopathy means that practitioner and patient can experiment until they find something that works without concern for side effects. Traditional medicine, they argue, assaults the body with a cocktail of drugs that only tackles the symptoms of disease, while homeopathy has its sights aimed on the causes.\r\n\r\nHomeopaths suggest this approach leads to kinder, gentler, more effective treatment. Finally, critics allege that when homeopathy has produced good results, these are exceedingly dependent on the placebo effect, and cannot justify the resources, time and expense that the homeopathic tradition absorbs. The placebo effect is a term that describes beneficial outcomes from a treatment than can be attributed to the patient\'s expectations concerning the treatment rather than from the treatment itself. Basically, the patient \'thinks\' himself into feeling better. Defenders suggest that homeopathy can go beyond this psychological level. They point to the successful results of homeopathy on patients who are unconscious at the time of treatment, as well as on animals.', '', 2, NULL),
(93, 72, 'Part 3', '', 'uploads/audio/1781245216_Test1 Part1.mp3', 3, NULL),
(94, 75, 'Passage 1', 'Bioluminescence\r\nA. In the pitch-black waters of the ocean\'s aphotic zone—depths from 1000m to the sea floor—good eye sight does not count for very much on its own. Caves, in addition, frequently present a similar problem: the complete absence of natural light at any time of the day. This has not stopped some organisms from turning these inhospitable environments into their homes, and in the process many have created their own forms of light by developing one of the stunning visual marvels of the biological universe —bioluminescence.\r\n\r\nB. Many people will encounter bioluminescence at some point in their life, typically in some form of glowworm, which is found on most continents. North and South America are home to the \'firefly\', a glowing beetle which is known as a glow- worm during its larvae stage. Flightless glowing beetles and worms are also found in Europe, Asia, Australia and New Zealand. Less common flies, centipedes, mollusks and snails have bioluminescent qualities as well, as do some mushrooms. The most dramatic examples of bioluminescence , however, are found deep below the ocean\'s surface, where no sunlight can penetrate at all. Here, anglerfish, cookie-cutter sharks, flashlight fish, lantern fish, gulper eels, viper fish and many other species have developed bioluminescence in unique and creative ways to facilitate their lives.\r\n\r\nC. The natural uses of bioluminescence vary widely, and organisms have learnt to be very creative with its use. Fireflies employ bioluminescence primarily for reproductive means—their flashing patterns advertise a firefly\'s readiness to breed. Some fish use it as a handy spotlight to help them locate prey. Others use it as a lure; the anglerfish, for example, dangles a luminescent flare that draws in gullible, smaller fishes which get snapped up by the anglerfish in an automated reflex. Sometimes bioluminescence is used to resist predators. Vampire squids eject a thick cloud of glowing liquid from the tip of its arms when threatened, which can be disorientating. Other species use a single, bright flash to temporarily blind their attacker, with an effect similar to that of an oncoming car which has not dipped its headlights.\r\n\r\nD. Humans have captured and utilised bioluminescence by developing, over the last decade, a technology known as Bioluminescence Imaging (BLI). BLI involves the extraction of a DNA protein from a bioluminescent organism, and then the integration of this protein into a laboratory animal through trans-geneticism. Researchers have been able to use luminised pathogens and cancer cell lines to track the respective spread of infections and cancers. Through BLI, cancers and infections can be observed without intervening in a way that affects their independent development. In other words , while an ultra-sensitive camera and bioluminescent proteins add a visual element, they do not disrupt or mutate the natural processes. As a result, when testing drugs and treatments, researchers are permitted a single perspective of a therapy\'s progression.\r\n\r\nE. Once scientists learn how to engineer bioluminescence and keep it stable in large quantities, a number of other human uses for it will become available. Glowing trees have been proposed as replacements for electric lighting along busy roads, for example, which would reduce our dependence on non-renewable energy sources. The same technology used in Christmas trees for the family home would also eliminate the fire danger from electrical fairy lights. It may also be possible for crops and plants to luminesce when they require watering, and for meat and dairy products to \'tell us\' when they have become contaminated by bacteria. In a similar way, forensic investigators could detect bacterial species on corpses through bioluminescence. Finally, there is the element of pure novelty. Children\'s toys and stickers are often made with glow-in-the-dark qualities, and a biological form would allow rabbits, mice, fish, and other pets to glow as well.', '', 2, NULL),
(95, 75, 'Passage 2', 'CHANGES IN MALE BODY IMAGE\r\nA. The pressures on women to look slender, youthful and attractive have been extensively documented, but changing expectations for women\'s bodies have varied widely. From voluptuous and curvy in the days of Marilyn Monroe, to slender and androgynous when Twiggy hit the London scene in the mid-1960s, and then on to the towering Amazonian models of the 1980s and the \'heroin chic\' and size-zero obsession of today, it is not just clothes that go in and out of fashion for women. The prevailing notion of the perfect body for men, however, has remained remarkably static: broad shoulders, a big chest and arms, and rippling, visible abdominal muscles and powerful legs have long been the staple ingredients of a desirable male physique.\r\n\r\nB. A growing body of evidence suggests this is changing, however. Rootsteins, a mannequin design company in Britain, has released its newest male model—the homme nouveau —with a cinched-in 27-inch waist. \'To put that into perspective ,\' says one female fashion reporter, \'I had a 27-inch waist when I was thirteen...and I was really skinny.\' The company suggests that the homme nouveau \'redresses the prevailing \'beefcake\' figure by carving out a far more streamlined, sinuous silhouette to match the edgier attitude of a new generation\'.\r\n\r\nC. Elsewhere in the fashion industry, the label American Apparel is releasing a line of trousers in sizes no larger than a 30-inch waist, which squeezes out most of the younger male market who have an average waistline over five inches larger. Slender young men are naturally starting to dominate the catwalks and magazine pages as well. \'No one wanted the big guys,\' model David Gandy has said, describing how his muscled physique was losing him jobs. \'It was all the skinny, androgynous look. People would look at me very, very strangely when I went to castings.\'\r\n\r\nD. Achieving such a physique can be unattainable for those without the natural genetic make-up. \'I don\'t know that anyone would consider my body archetypal or as an exemplar to work towards,\' notes model Davo McConville. \'You couldn\' t aim for this; it\'s defined by a vacuum of flesh, by what it\'s not.\' Nevertheless, statistics suggest it is not just an obsession of models, celebrities and the media—more and more ordinary men are prepared to go to great lengths for a slender body. One indication is the growing number of men who are discovering surgical reconstruction. Male breast-reduction has become especially popular; in 2009 the year-on-year growth rate for this procedure rose to 44 percent in the United Kingdom. Liposuction also remains popular in the market for male body reconstructive surgery, with 35,000 such procedures being performed on men every year.\r\n\r\nE. Additionally, more men now have eating disorders than ever before. These are characterised by normal eating habits, typically either the consumption of insufficient or excessive amounts of food. Eating disorders are detrimental to the physical and mental condition of people who suffer from them , and the desire to achieve unrealistic physiques has been implicated as a cause. In 1990 only 10% of people suffering from anorexia or bulimia were believed to be male, but this figure has climbed steadily to around one quarter today. Around two in five binge eaters are men. Women still make up the majority of those afflicted by eating disorders, but the perception of it being a \'girly\' problem has contributed to men being less likely to pursue treatment. In 2008,male eating disorders were thrust into the spotlight when former British Deputy Prime Minister, John Prescott, admitted to habitually gorging on junk food and then inducing himself to vomit while in office. \'I never admitted to this out of the shame and embarrassment,\' he said. \'I found it difficult as a man like me to admit that I suffered from bulimia.\'\r\n\r\nF. In some respects, the slim male silhouette seems to be complementing, rather than displacing, the GI Joe physique. Men\'s Health , one of the only titles to weather the floundering magazine market with sales increasing to a quarter of a million per issue, has a staple diet of bulky men on the cover who entice readers with the promise of big, powerful muscles. Advertising executives and fashion editors suggest that in times of recession and political uncertainty, the more robust male body image once again becomes desirable. Academic research supports this claim, indicating that more \'feminine\' features are desirable for men in comfortable and secure societies, while \'masculine\' physical traits are more attractive where survival comes back to the individual. A University of Aberdeen study, conducted using 4,500 women from over 30 countries, found a pronounced correlation between levels of public healthcare and the amount of effeminacy women preferred in their men. In Sweden, the country considered to have the best healthcare, 68 percent of women preferred the men who were shown with feminine facial features. In Brazil, the country with the worst healthcare in the study, only 45 percent of women were so inclined. \'The results suggest that as healthcare improves, more masculine men fall out of favour,\' the researchers concluded.more masculine men fall out of favour,\' the researchers concluded. \r\n\r\nG. Ultimately, columnist Polly Vernon has written, we are left with two polarised ideals of masculine beauty. One is the sleek, slender silhouette that exudes cutting-edge style and a wealthy, comfortable lifestyle. The other is the \'strong, muscular, austerity-resistant\' form that suggests a man can look after himself with his own bare hands. These ideals co-exist by pulling men in different directions and encouraging them to believe they must always be chasing physical perfection, while simultaneously destabilising any firm notions of what physical perfection requires.\r\n\r\nH. As a result, attaining the ideal body becomes an ever more futile and time-consuming task. Vernon concludes that this means less time for the more important things in life, and both sexes should resist the compulsive obsession with beauty.', '', 2, NULL),
(96, 75, 'Passage 3', 'EATS, SHOOTS AND LEAVES\r\n—a book review\r\n\r\nThe title of Eats, Shoots and Leaves refers to a famously misplaced comma in a wildlife manual that ended up suggesting a panda rather violently \'eats, shoots and leaves\' instead of eating shoots and leaves. The author of this book, journalist Lynne Truss, is something akin to a militant linguist, dedicating this \'zero tolerance\' manifesto on grammar to the striking Bolshevik printers of St. Petersburg who, in demanding the same remuneration for punctuation as they received for letters, ended up setting in motion the first Russian Revolution.\r\n\r\nSome of the book involves humorous attacks on erroneous punctuation. There is the confused Shakespearian thespian who inadvertently turns a frantic plea: \'Go, get him surgeons!\' into the cheerful encouragement of \'Go get him, surgeons!\' Street and shop signs have a ubiquitous presence. A bakery declares \'FRESH DONUT\'S SOLD HERE\' and a florist curiously announces that \'Pansy\'s here!\' (Is she?). The shameless title of a Hollywood film Two Weeks Notice is reeled in for criticism—\'Would they similarly call it One Weeks Notice ?\', Truss enquires—and sometimes, as in the case of signs promoting \'ANTIQUE\'S\' and \'Potatoe\'s\'—one questions whether we are bearing witness to new depths of grammar ignorance, or a postmodern caricature of atrocious punctuation. Eats, Shoots and Leaves is not just a piece of comedy and ridicule, however, and Truss has plenty to offer on the question of proper grammar usage. If you have ever wondered whether it is acceptable to simply use an \'em dash\' 1 in place of a comma—the verdict from Truss is that you can. \'The dash is less formal than the semicolon, which makes it more attractive,\' she suggests. \'It enhances conversational tone; and...it is capable of quite subtle effects.\' The author concludes, with characteristic wry condescension, that the em dash\'s popularity largely rests on people knowing it is almost impossible to use incorrectly. Truss is a personal champion of the semicolon, a historically contentious punctuation mark elsewhere maligned by novelist Kurt Vonnegut Jr., as a \'transvestite hermaphrodite representing absolutely nothing\'. Coming to the semicolon\'s defense, Truss suggests that, while it can certainly be over-used—she refers to the dying words of one 20th century writer: \'I should have used fewer semicolons\'—the semicolon can perform the role of a \'a kind of Special Policeman in the event of comma fights\'.\r\n\r\nTruss has come under criticism on two broad points. The first argument criticises the legitimacy of her authority as a punctuation autocrat. Louis Menand, writing in the New Yorker , details Eats, Shoots and Leaves\' numerous grammatical and punctuation sins: a comma-free non-restrictive clause; a superfluous ellipsis; a misplaced apostrophe; a misused parenthesis; two misused semicolons; an erroneous hyphen in the word \'abuzz\', and so on. In fact, as Menand notes, half the semicolons in the Truss book are spuriously deployed because they stem from the author\'s open flouting of the rule that semicolons must only connect two independent clauses. \'Why would a person not just vague about the rules but disinclined to follow them bother to produce a guide to punctuation?\' Menand inquires. Ultimately, he holds Truss accused of producing a book that pleases those who \'just need to vent\' and concludes that Eats, Shoots and Leaves is actually a tirade against the decline of language and print that disguises itself, thinly and poorly, as some kind of a style manual.\r\n\r\nLinguist David Chrystal has criticised what he describes as a \'linguistic purism\' coursing through Truss\' book. Linguistic purism is the notion that one variety of language is somehow more pure than others, with this sense of purity often based on an idealised historical point in the language\'s development, but sometimes simply in reference to an abstract ideal. In The Fight for English: How Language Pundits Ate , Shot and Left , Chrystal—a former colleague of Truss—condemns the no-holds-barred approach to punctuation and grammar. \'Zero tolerance does not allow for flexibility,\' he argues. \'It is prescriptivism taken to extremes. It suggests that language is in a state where all the rules are established with 100 per cent certainty. The suggestion is false. We do not know what all the rules of punctuation are. And no rule of punctuation is followed by all of the people all of the time.\'\r\n\r\nOther detractors of Truss\' \'prescriptivism\' are careful to disassociate needless purism from robust and sensible criticism, an oppositional stance they call descriptivism. \'Don\'t ever imagine,\' Geoffrey K. Pullum on the Language Log emphasises, \'that I think all honest attempts at using English are just as good as any others. [Bad] writing needs to be fixed. But let\'s make sure we fix the right things.\' In other words, we do not require a dogmatic approach to clean up misused language. Charles Gaulke concurs, noting that his opposition to \'prescriptivism\' does not require contending with the existence of standards themselves, but questioning whether our standards should determine what works, or whether what works should determine our standards.\r\n\r\nUltimately, it is unlikely the purists and pedagogues will ever make absolute peace with those who see language as a fluid, creative process within which everyone has a role to play. Both sides can learn to live in a sort of contentious harmony, however. Creativity typically involves extending, adapting and critiquing the status quo, and revising and reviving old traditions while constructing new ones. Rules must exist in order for this process to take place, if only for them to be broken. On the flip side, rules have an important role to play in guiding our language into forms that can be accessed by people across all manner of differences, so it is vital to acknowledge the extent to which they can be democratic, rather than merely autocratic in function. Nevertheless, all the regulations in the world cannot stem the natural spring of language, which bursts through rivets and snakes around the dams that linguistic authorities may try to put in place. We should celebrate rather than curse these inevitable tensions.\r\n*1. Em dash=——', '', 2, NULL),
(97, 76, 'Part 1', '', 'uploads/audio/1781246962_Test1 Part1.mp3', 3, NULL),
(98, 76, 'Part 2 ', '', 'uploads/audio/1781247299_Test1 Part1.mp3', 3, NULL),
(99, 76, 'Part 3', '', 'uploads/audio/1781247627_Test1 Part1.mp3', 3, NULL),
(100, 76, 'Part 4 ', '', 'uploads/audio/1781247892_Test1 Part1.mp3', 3, NULL),
(101, 72, 'Part 4', '', 'uploads/audio/1781248576_Test1 Part1.mp3', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cahoc`
--

CREATE TABLE `cahoc` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `status` enum('Active','Inactive') DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cahoc`
--

INSERT INTO `cahoc` (`id`, `name`, `status`) VALUES
(1, 'Ca 1: 9h00-10h30', 'Active'),
(2, 'Ca 2: 14h00-15h30', 'Active'),
(3, 'Ca 3: 16h00-17h30', 'Active'),
(4, 'Ca 4: 18h00-19h30', 'Active'),
(5, 'Ca 5: 20h00-21h30', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `cau_hoi`
--

CREATE TABLE `cau_hoi` (
  `id` int(11) NOT NULL,
  `de_thi_id` int(11) NOT NULL,
  `bai_doc_id` int(11) NOT NULL,
  `loai_cau_hoi_id` int(11) NOT NULL,
  `so_thu_tu` int(11) NOT NULL DEFAULT 0,
  `thu_tu` int(11) NOT NULL,
  `noi_dung_cau_hoi` text DEFAULT NULL,
  `ghi_chu_giai_thich` text DEFAULT NULL,
  `diem` decimal(10,2) DEFAULT 1.00,
  `dap_an_dung` varchar(255) NOT NULL,
  `loai_cau_hoi` varchar(50) DEFAULT NULL,
  `loai_ky_nang` int(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cau_hoi`
--

INSERT INTO `cau_hoi` (`id`, `de_thi_id`, `bai_doc_id`, `loai_cau_hoi_id`, `so_thu_tu`, `thu_tu`, `noi_dung_cau_hoi`, `ghi_chu_giai_thich`, `diem`, `dap_an_dung`, `loai_cau_hoi`, `loai_ky_nang`) VALUES
(392, 0, 86, 0, 0, 1, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Complete the sentences below.</em></p>\r\n\r\n<p><em>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</em></p>\r\n\r\n<p><em>Choose<strong>&nbsp;NO MORE THAN THREE WORDS</strong>&nbsp;from the text for each answer.</em></p>\r\n\r\n<p><em>Write your answers in&nbsp;<strong>boxes 1-8</strong>&nbsp;on your answer sheet.</em></p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>Quotes are given with (1) ________ to buy.</div></div>', NULL, 1.00, 'no obligation', 'fill_in', 2),
(393, 0, 86, 0, 0, 2, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>There is a tendency to (2) ________ drivers over a certain age.</div></div>', NULL, 1.00, 'discriminate', 'fill_in', 2),
(394, 0, 86, 0, 0, 3, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Those paying in (3) ________ will not be liable for extra interest.</div></div>', NULL, 1.00, 'monthly instalments', 'fill_in', 2),
(395, 0, 86, 0, 0, 4, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Provision of (4) ________ will ensure you are not left without a means of transport.</div></div>', NULL, 1.00, 'a courtesy car', 'fill_in', 2),
(396, 0, 86, 0, 0, 5, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>To receive full benefit from the policy, (5) ________ is required.</div></div>', NULL, 1.00, 'comprehensive insurance cover', 'fill_in', 2),
(397, 0, 86, 0, 0, 6, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Should (6) ________ be required, medical transfers may be possible.</div></div>', NULL, 1.00, 'hospitalisation', 'fill_in', 2),
(398, 0, 86, 0, 0, 7, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Claimants are entitled to a maximum of £100 after a breakdown, should (7) ________ arise.</div></div>', NULL, 1.00, 'an emergency', 'fill_in', 2),
(399, 0, 86, 0, 0, 8, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>By phoning our (8) ________ you can receive a quote today.</div></div>', NULL, 1.00, 'UK-based team', 'fill_in', 2),
(400, 0, 86, 0, 0, 9, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Look at the&nbsp;<strong>five&nbsp;</strong>advertisements,&nbsp;<strong>A-E</strong>, referring to winter events in London.</em></p>\r\n\r\n<p>Which advertisement mentions the following?</p>\r\n\r\n<p><em>Write the correct letter,&nbsp;<strong>A-E</strong>, in boxes<strong>&nbsp;9-14</strong>&nbsp;on your answer sheet.</em></p>\r\n\r\n<p><em>You may use any<strong>&nbsp;letter more than once.</strong></em></p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>additional costs</div></div>', NULL, 1.00, 'B', 'fill_in', 2),
(401, 0, 86, 0, 0, 10, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>fluctuation in public attendance</div></div>', NULL, 1.00, 'D', 'fill_in', 2),
(402, 0, 86, 0, 0, 11, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>a possible source of regret</div></div>', NULL, 1.00, 'A', 'fill_in', 2),
(403, 0, 86, 0, 0, 12, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>seasonal food on offer</div></div>', NULL, 1.00, 'C', 'fill_in', 2),
(404, 0, 86, 0, 0, 13, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>a change in career</div></div>', NULL, 1.00, 'A', 'fill_in', 2),
(405, 0, 86, 0, 0, 14, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>seasonally induced mood changes</div></div>', NULL, 1.00, 'E', 'fill_in', 2),
(406, 0, 87, 0, 0, 1, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'SYLVIA', 'fill_in', 3),
(407, 0, 87, 0, 0, 2, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'ENGLAND', 'fill_in', 3),
(408, 0, 87, 0, 0, 3, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, '26TH (OF)', 'fill_in', 3),
(409, 0, 87, 0, 0, 4, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'TWO', 'fill_in', 3),
(410, 0, 87, 0, 0, 5, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, '(ON) HOLIDAY', 'fill_in', 3),
(411, 0, 87, 0, 0, 6, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'APARTMENT', 'fill_in', 3),
(412, 0, 87, 0, 0, 7, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'SECURE', 'fill_in', 3),
(413, 0, 87, 0, 0, 8, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'MOTORWAY', 'fill_in', 3),
(414, 0, 87, 0, 0, 9, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'PALM BEACH', 'fill_in', 3),
(415, 0, 87, 0, 0, 10, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, '1500', 'fill_in', 3),
(419, 0, 91, 0, 0, 15, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Reading Passage 2 has six sections, A-F.</em><br />\r\n<em>Choose the correct headings for sections A-F from the list of headings below.</em><br />\r\n<em>Write the correct number, i-x, in boxes 15-20.</em></p>\r\n\r\n<p><strong>List of Headings</strong></p>\r\n\r\n<p>i. Construction of special cinemas for 3-D<br />\r\nii. Good returns forecast for immediate future<br />\r\niii. The greatest 3-D film of all time<br />\r\niv. End of traditional movies for children<br />\r\nv. Early developments<br />\r\nvi. New technology diminishes the art<br />\r\nvii. The golden age of movies<br />\r\nviii. In defence of 3-D<br />\r\nix. 3-D is here to stay<br />\r\nx. Undesirable visual effects</p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>Section A</div></div>', NULL, 1.00, 'vii', 'fill_in', 2),
(420, 0, 91, 0, 0, 16, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Section B</div></div>', NULL, 1.00, 'ii', 'fill_in', 2),
(421, 0, 91, 0, 0, 17, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Section C</div></div>', NULL, 1.00, 'x', 'fill_in', 2),
(422, 0, 91, 0, 0, 18, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Section D</div></div>', NULL, 1.00, 'v', 'fill_in', 2),
(423, 0, 91, 0, 0, 19, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Section E</div></div>', NULL, 1.00, 'iii', 'fill_in', 2),
(424, 0, 91, 0, 0, 20, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Section F</div></div>', NULL, 1.00, 'i', 'fill_in', 2),
(425, 0, 92, 0, 0, 21, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Complete each sentence with the correct ending, A-K, below.</em><br />\r\n<em>Write the correct letter, A-K, in boxes 21-27.</em><br />\r\nA. avoid the unpredictable outcomes of combining many remedies at once.<br />\r\nB. explain the success of 18th century apothecary medicine.<br />\r\nC. produce fever-like symptoms in a healthy person.<br />\r\nD. keep antibody molecules active in parts as low as 0.01%.<br />\r\nE. support the notion of&nbsp;<em>simila similibus</em>&nbsp;.<br />\r\nF. offer more remedial choice.<br />\r\nG. produce a less effective dose.<br />\r\nH. recreate the original results.<br />\r\nI. retain qualities of an antibody to which they were previously exposed.<br />\r\nJ. satisfy the demand of buyers.<br />\r\nK. treat effectively someone with a fever.</p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>In the late 18th century, Hahnemann discovered that quinine was able to</div></div>', NULL, 1.00, 'G', 'fill_in', 2),
(426, 0, 92, 0, 0, 22, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>The effectiveness of vaccinations also helps to</div></div>', NULL, 1.00, 'I', 'fill_in', 2),
(427, 0, 92, 0, 0, 23, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Benveniste argued in the journal Nature that water molecules possess the ability to</div></div>', NULL, 1.00, 'A', 'fill_in', 2),
(428, 0, 92, 0, 0, 24, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Attempts to verify Benvenistes findings were unable to</div></div>', NULL, 1.00, 'E', 'fill_in', 2),
(429, 0, 92, 0, 0, 25, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Attempts to verify Benvenistes findings were unable to</div></div>', NULL, 1.00, 'C', 'fill_in', 2),
(430, 0, 92, 0, 0, 26, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>The purpose of the single remedy is to</div></div>', NULL, 1.00, 'D', 'fill_in', 2),
(431, 0, 92, 0, 0, 27, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Classical homeopaths suggest combination remedies have been created to</div></div>', NULL, 1.00, 'B', 'fill_in', 2),
(432, 0, 88, 0, 0, 11, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Complete the sentences below.</em><br />\r\n<em>Write&nbsp;<strong>NO MORE THAN TWO WORDS</strong>&nbsp;for each answer.</em></p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>You can become more confident by using ______.</div></div>', NULL, 1.00, 'THINKING', 'fill_in', 3),
(433, 0, 88, 0, 0, 12, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>More confidence results in better ______.</div></div>', NULL, 1.00, 'PERFORMANCE', 'fill_in', 3),
(434, 0, 88, 0, 0, 13, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>A good strategy to build confidence is to get rid of negative memories of mistakes and failures and, instead, concentrate on ______.</div></div>', NULL, 1.00, 'SUCCESSFUL OUTCOMES', 'fill_in', 3),
(435, 0, 88, 0, 0, 14, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Frequent ______ of positive imagery is necessary for success.</div></div>', NULL, 1.00, 'REHEARSAL', 'fill_in', 3),
(436, 0, 88, 0, 0, 15, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Mental positivity is not enough—you also have to act in a confident manner—so _________ is important too.</div></div>', NULL, 1.00, 'BODY LANGUAGE', 'fill_in', 3),
(437, 0, 88, 0, 0, 16, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Setting and achieving goals results in brain activity that brings about an experience of ______.</div></div>', NULL, 1.00, 'HAPPINESS', 'fill_in', 3),
(438, 0, 88, 0, 0, 17, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Complete the flow chart below.</em><br />\r\n<em>Write&nbsp;<strong>NO MORE THAN TWO WORDS</strong>&nbsp;for each answer.</em></p>\r\n\r\n<p><strong>Goal Setting</strong></p>\r\n\r\n<p>Set an&nbsp;<u>__&nbsp;<u>__17__</u>&nbsp;__</u>&nbsp;goal.<br />\r\n&darr;<br />\r\nDecide on incentives.<br />\r\n&darr;<br />\r\n<u>__&nbsp;<u>__18__</u>&nbsp;__</u>&nbsp;steps along the way.<br />\r\n&darr;<br />\r\nGather&nbsp;<u>__&nbsp;<u>__19__</u>&nbsp;__</u><br />\r\n&darr;<br />\r\nTake the first step.<br />\r\n&darr;<br />\r\nKeep a&nbsp;<u>__&nbsp;<u>__20__</u>&nbsp;__</u>&nbsp;.</p>\r\n</div></div>', NULL, 1.00, 'APPROPRIATE', 'fill_in', 3),
(439, 0, 88, 0, 0, 18, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'WORK OUT [OR] PREPARE (FOR)', 'fill_in', 3),
(440, 0, 88, 0, 0, 19, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'RESOURCES', 'fill_in', 3),
(441, 0, 88, 0, 0, 20, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'PROGRESS LOG', 'fill_in', 3),
(442, 0, 93, 0, 0, 21, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Julia and Bobs science project is due</p>\r\n\r\n<p>A. next week.</p>\r\n\r\n<p>B. next month.</p>\r\n\r\n<p>C. next year.</p>\r\n</div></div>', NULL, 1.00, 'C', 'multiple_choice', 3),
(443, 0, 93, 0, 0, 22, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>All the materials they use must be</p>\r\n\r\n<p>A. recycled.</p>\r\n\r\n<p>B. inexpensive.</p>\r\n\r\n<p>C. available in the lab.</p>\r\n</div></div>', NULL, 1.00, 'B', 'multiple_choice', 3),
(444, 0, 94, 0, 0, 1, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Choose the correct headings for sections A-E from the list of headings below.</em><br />\r\n<em>Write the correct number, i-ix, in boxes 1-5.</em></p>\r\n\r\n<p><strong>List of Headings</strong><br />\r\ni. Mushrooms that glow in the dark<br />\r\nii. Bright creatures on land and in the sea<br />\r\niii. Evolution&#39;s solution<br />\r\niv. Cave-dwelling organisms<br />\r\nv. Future opportunities in biological engineering<br />\r\nvi. Nature&#39;s gift to medicine<br />\r\nvii. Bioluminescence in humans<br />\r\nviii. Purposes of bioluminescence in the wild<br />\r\nix. Luminescent pets</p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>Section A</div></div>', NULL, 1.00, 'v', 'fill_in', 2),
(445, 0, 94, 0, 0, 2, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Section B</div></div>', NULL, 1.00, 'ii', 'fill_in', 2),
(446, 0, 94, 0, 0, 3, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Section C</div></div>', NULL, 1.00, 'iv', 'fill_in', 2),
(447, 0, 94, 0, 0, 4, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Section D</div></div>', NULL, 1.00, 'iii', 'fill_in', 2),
(448, 0, 94, 0, 0, 5, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Section E</div></div>', NULL, 1.00, 'i', 'fill_in', 2),
(449, 0, 94, 0, 0, 6, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Choose&nbsp;<strong>FOUR</strong>&nbsp;letters, A-G.</em><br />\r\n<em>Write the correct letters in boxes 6-9.</em><br />\r\nWhich&nbsp;<strong>FOUR</strong>&nbsp;uses are listed for bioluminescence in nature?<br />\r\nA. ways of attracting food<br />\r\nB. tracing the spread of diseases<br />\r\nC. mating signals<br />\r\nD. growing trees for street lighting<br />\r\nE. drug trials<br />\r\nF. defensive tactics<br />\r\nG. a torch to identify food</p>\r\n</div></div>', NULL, 1.00, 'E', 'fill_in', 2),
(450, 0, 94, 0, 0, 7, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'B', 'fill_in', 2),
(451, 0, 94, 0, 0, 8, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'G', 'fill_in', 2),
(452, 0, 94, 0, 0, 9, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'F', 'fill_in', 2),
(453, 0, 94, 0, 0, 10, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Complete the sentences below.</em><br />\r\n<em>Choose&nbsp;<strong>NO MORE THAN TWO WORDS</strong>&nbsp;from the passage for each answer.</em><br />\r\n<em>Write your answers in boxes 10-13.</em></p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>The luminescent fluid that a Vampire Squid emits has a ______ effect on its predator.</div></div>', NULL, 1.00, 'box', 'fill_in', 2),
(454, 0, 94, 0, 0, 11, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>In order to use bioluminescence in a trans-genetic environment, ______ must first be removed from a bioluminescent creature.</div></div>', NULL, 1.00, 'word', 'fill_in', 2),
(455, 0, 94, 0, 0, 12, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>In order to use bioluminescence in a trans-genetic environment, ______ must first be removed from a bioluminescent creature.</div></div>', NULL, 1.00, 'gift', 'fill_in', 2),
(456, 0, 94, 0, 0, 13, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>In the future, ______ may be able to use bioluminescence to identify evidence on dead bodies.</div></div>', NULL, 1.00, 'letter', 'fill_in', 2),
(457, 0, 95, 0, 0, 14, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Reading&nbsp;Passage 2 has eight paragraphs, A-H.<br />\r\nWhich paragraph contains the following information?<br />\r\n<em>Write the correct letter, A-H, in boxes 14-20.</em><br />\r\n<em><strong>NB</strong>&nbsp;You may use any letter more than once.</em></p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>an opinion on whether body image changes have positive or negative effects</div></div>', NULL, 1.00, 'A', 'fill_in', 2),
(458, 0, 95, 0, 0, 15, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>a historical comparison of gendered body images</div></div>', NULL, 1.00, 'D', 'fill_in', 2),
(459, 0, 95, 0, 0, 16, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>a humiliating confession of overeating by a public figure</div></div>', NULL, 1.00, 'H', 'fill_in', 2),
(460, 0, 95, 0, 0, 17, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>a cosmetic operation that has become increasingly popular</div></div>', NULL, 1.00, 'C', 'fill_in', 2),
(461, 0, 95, 0, 0, 18, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>a health condition afflicting increasing numbers of men</div></div>', NULL, 1.00, 'B', 'fill_in', 2),
(462, 0, 95, 0, 0, 19, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>the effect of changing body ideals on a male model</div></div>', NULL, 1.00, 'E', 'fill_in', 2),
(463, 0, 95, 0, 0, 20, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>an explanation of how living standards affect the desirability of male physiques</div></div>', NULL, 1.00, 'G', 'fill_in', 2),
(464, 0, 95, 0, 0, 21, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Do the following statements agree with the information given in Reading Passage 2?<br />\r\n<em>In boxes 21-26, write</em></p>\r\n\r\n<p><em>TRUE if the statement agrees with the views of the writer</em><br />\r\n<em>&nbsp;FALSE if the statement contradicts the views of the writer</em><br />\r\n<em><strong>NOT GIVEN</strong>&nbsp;if it is impossible to say what the writer thinks about this</em></p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>A thin body is achievable for men regardless of their genes.</div></div>', NULL, 1.00, 'TRUE', 'true_false', 2),
(465, 0, 95, 0, 0, 22, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Male liposuction is more popular than male breast-reduction.</div></div>', NULL, 1.00, 'NOT GIVEN', 'true_false', 2),
(466, 0, 95, 0, 0, 23, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Eating disorders harm the mind and body.</div></div>', NULL, 1.00, 'FALSE', 'true_false', 2),
(467, 0, 95, 0, 0, 24, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Women seek help for eating disorders more often than men.</div></div>', NULL, 1.00, 'TRUE', 'true_false', 2),
(468, 0, 95, 0, 0, 25, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Women seek help for eating disorders more often than men.</div></div>', NULL, 1.00, 'NOT GIVEN', 'true_false', 2),
(469, 0, 95, 0, 0, 26, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>As public healthcare improves men become more feminine.</div></div>', NULL, 1.00, 'FALSE', 'true_false', 2),
(470, 0, 96, 0, 0, 27, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Look at the following statements (Questions 27-32) and the list of people below.</em><br />\r\n<em>Match each statement with the correct person, A-E.</em><br />\r\n<em>Write the correct letter, A-E, in boxes 27-32.</em><br />\r\n<em><strong>NB</strong>&nbsp;You may use any letter more than once.</em></p>\r\n\r\n<p><strong>List of People</strong><br />\r\nA. Kurt Vonnegut Jr.<br />\r\nB. Louis Menand<br />\r\nC. David Chrystal<br />\r\nD. Geoffrey K. Pullum<br />\r\nE. Charles Gaulke</p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>Mistakes should be corrected on the basis of common sense.</div></div>', NULL, 1.00, 'D', 'fill_in', 2),
(471, 0, 96, 0, 0, 28, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>No one has legitimacy as an ultimate authority on punctuation use.</div></div>', NULL, 1.00, 'E', 'fill_in', 2),
(472, 0, 96, 0, 0, 29, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Eats, Shoots and Leaves is not the type of book it claims to be.</div></div>', NULL, 1.00, 'A', 'fill_in', 2),
(473, 0, 96, 0, 0, 30, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>The idea that some forms of language can be better than others is wrong.</div></div>', NULL, 1.00, 'C', 'fill_in', 2),
(474, 0, 96, 0, 0, 31, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>The idea that some forms of language can be better than others is wrong.</div></div>', NULL, 1.00, 'A', 'fill_in', 2),
(475, 0, 96, 0, 0, 32, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>The idea that some forms of language can be better than others is wrong.</div></div>', NULL, 1.00, 'F', 'fill_in', 2),
(476, 0, 96, 0, 0, 33, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Complete the summary below.</em><br />\r\n<em>Choose&nbsp;<strong>NO MORE THAN THREE WORDS</strong>&nbsp;from the passage for each answer.</em><br />\r\n<em>Write your answers in boxes 33-37.</em><br />\r\n<em>Eats, Shoots and Leaves</em>&nbsp;is a book on punctuation by journalist Lynne Truss, who could be described as a&nbsp;<u>__<u>__33__</u>__</u>&nbsp;She dedicates the book to the Bolshevik Printers who started the&nbsp;<u>__<u>__34__</u>__</u>&nbsp;by protesting for better pay conditions. The book is partly a humorous criticism of incorrect punctuation. Some of the examples are so bad it is possible that they are actually a&nbsp;<u>__<u>__35__</u>__</u>&nbsp;.<br />\r\nTruss also guides the reader on correct punctuation usage. She likes the em dash because it is not as&nbsp;<u>__<u>__36__</u>__</u>&nbsp;as the semicolon, for example, but remains a&nbsp;<u>__<u>__37__</u>__</u>&nbsp;of the latter due to its ability to discipline areas of text that are crowded with commas.</p>\r\n</div></div>', NULL, 1.00, 'book', 'fill_in', 2),
(477, 0, 96, 0, 0, 34, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'crowded with', 'fill_in', 2),
(478, 0, 96, 0, 0, 35, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'dash', 'fill_in', 2),
(479, 0, 96, 0, 0, 36, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'possible', 'fill_in', 2),
(480, 0, 96, 0, 0, 37, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'punctuation', 'fill_in', 2),
(481, 0, 96, 0, 0, 38, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Choose&nbsp;<strong>THREE</strong>&nbsp;letters, A-G.</em><br />\r\n<em>Write the correct letters in boxes 38-40.</em><br />\r\nWhich&nbsp;<strong>THREE</strong>&nbsp;of the following statements form part of the author&#39;s conclusion?<br />\r\nA. Rules prevent the creation of new things.<br />\r\nB. A centralised point of control can effectively guide the flow of language.<br />\r\nC. Both the descriptivists and prescriptivists have important roles to play in language evolution.<br />\r\nD. Disputes over matters of language rules need not be condemned.<br />\r\nE. Prescriptivists and descriptivists are both wrong.<br />\r\nF. Rules help everyone use language and do not merely prescribe usage.<br />\r\nG. An essential part of creativity is the rejection of that which has come before.</p>\r\n</div></div>', NULL, 1.00, 'D', 'fill_in', 2),
(482, 0, 96, 0, 0, 39, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'E', 'fill_in', 2),
(483, 0, 96, 0, 0, 40, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'F', 'fill_in', 2),
(484, 0, 97, 0, 0, 1, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Complete the form below.</em><br />\r\n<em>Write&nbsp;<strong>NO MORE THAN TWO WORDS AND/OR A NUMBER</strong>&nbsp;for each answer.</em></p>\r\n\r\n<p><strong>REQUEST FOR COMMERCIAL LEASE</strong></p>\r\n\r\n<p><br />\r\n<strong>Name:</strong>&nbsp;Mr R. Rich<br />\r\n<strong>Company:</strong>&nbsp;ICT Industries<br />\r\n<strong>Preferred location:&nbsp;</strong><u>__&nbsp;</u><u><u>__1__</u></u><u>&nbsp;__</u><br />\r\n<strong>Near:&nbsp;</strong><u>__&nbsp;<u>__2__</u>&nbsp;__</u><br />\r\n<strong>Size:&nbsp;</strong><u>__&nbsp;</u><u><u>__3__</u></u><u>&nbsp;__</u><br />\r\n<strong>Number of staff:&nbsp;</strong><u>__&nbsp;</u><u><u>__4__</u></u><u>&nbsp;__</u><br />\r\n<strong>Special needs:&nbsp;</strong><u>__&nbsp;<u>__5__</u>&nbsp;__</u>&nbsp;access<br />\r\nparking for mobility scooter<br />\r\n<strong>Moving date:</strong>&nbsp;during month of&nbsp;<u>__&nbsp;<u>__6__</u>&nbsp;__</u></p>\r\n</div></div>', NULL, 1.00, 'CITY CENTRE', 'fill_in', 3),
(485, 0, 97, 0, 0, 2, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'TRANSPORT CENTRE', 'fill_in', 3),
(486, 0, 97, 0, 0, 3, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, '12000 SQUARE METRES', 'fill_in', 3),
(487, 0, 97, 0, 0, 4, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'FORTY', 'fill_in', 3),
(488, 0, 97, 0, 0, 5, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'WHEELCHAIR', 'fill_in', 3),
(489, 0, 97, 0, 0, 6, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'JULY', 'fill_in', 3),
(490, 0, 97, 0, 0, 7, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Complete the notes below.</em><br />\r\n<em>Write&nbsp;<strong>ONE WORD AND/OR A NUMBER</strong>&nbsp;for each answer.</em><br />\r\n<em><strong>Requirements:</strong></em><br />\r\n● Good lift access<br />\r\n● Large lobby<br />\r\n● Removal of some&nbsp;<u>__&nbsp;<u>__7__</u>&nbsp;__</u><br />\r\n●&nbsp;<u>__&nbsp;<u>__8__</u>&nbsp;__</u>&nbsp;too small&mdash;make bigger<br />\r\n● Change office near entry to storeroom<br />\r\n● New:<br />\r\n- paintwork<br />\r\n- lights<br />\r\n- blinds<br />\r\n-&nbsp;<u>__&nbsp;<u>__9__</u>&nbsp;__</u><br />\r\n● Minimum length of lease&nbsp;<u>__&nbsp;<u>__10__</u>&nbsp;__</u>&nbsp;(with right of renewal)</p>\r\n</div></div>', NULL, 1.00, 'WALLS', 'fill_in', 3),
(491, 0, 97, 0, 0, 8, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'KITCHEN', 'fill_in', 3),
(492, 0, 97, 0, 0, 9, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'CARPET', 'fill_in', 3),
(493, 0, 97, 0, 0, 10, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, '3', 'fill_in', 3),
(494, 0, 98, 0, 0, 11, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Complete the summary below.</em><br />\r\n<em>Write&nbsp;<strong>NO MORE THAN TWO WORDS</strong>&nbsp;for each answer.</em><br />\r\nAfter high school some people travel, find a(an)&nbsp;<u>__&nbsp;<u>__11__</u>&nbsp;__</u>&nbsp;or take on temporary work to save money for further education.<br />\r\nIf you decide to go straight on to more study, to start with you should think about your&nbsp;<u>__&nbsp;<u>__12__</u>&nbsp;__</u>&nbsp;. You&#39;ll also need to consider whether your&nbsp;<u>__&nbsp;<u>__13__</u>&nbsp;__</u>&nbsp;will help you eventually get a good job. After course selection, you should decide on study goals: how many papers to take and what&nbsp;<u>__&nbsp;<u>__14__</u>&nbsp;__</u>&nbsp;you want to achieve.</p>\r\n</div></div>', NULL, 1.00, 'JOB', 'fill_in', 3),
(495, 0, 98, 0, 0, 12, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'CAREER GOALS', 'fill_in', 3),
(496, 0, 98, 0, 0, 13, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'QUALIFICATION(S)', 'fill_in', 3),
(497, 0, 98, 0, 0, 14, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'GRADES', 'fill_in', 3),
(498, 0, 98, 0, 0, 15, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Where would you go for information or resources?<br />\r\n<em>Write the correct letter, A, B, or C next to questions 15-20.</em><br />\r\nA. from an Internet website<br />\r\nB. in the form of personal advice or guidance<br />\r\nC. on the availability of financial assistance</p>\r\n</div><div class=\'lbl-tieu-de-cau-hoi\'>Higher Education Providers</div></div>', NULL, 1.00, 'A', 'fill_in', 3),
(499, 0, 98, 0, 0, 16, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Apprenticeship Scheme</div></div>', NULL, 1.00, 'C', 'fill_in', 3),
(500, 0, 98, 0, 0, 17, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>School Careers Advisor</div></div>', NULL, 1.00, 'B', 'fill_in', 3),
(501, 0, 98, 0, 0, 18, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Career Services</div></div>', NULL, 1.00, 'A', 'fill_in', 3),
(502, 0, 98, 0, 0, 19, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Student Support Association</div></div>', NULL, 1.00, 'B', 'fill_in', 3),
(503, 0, 98, 0, 0, 20, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-tieu-de-cau-hoi\'>Libraries</div></div>', NULL, 1.00, 'C', 'fill_in', 3),
(504, 0, 99, 0, 0, 21, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p><em>Complete the notes below.</em><br />\r\n<em>Write&nbsp;<strong>NO MORE THAN THREE WORDS</strong>&nbsp;for each answer.</em><br />\r\n●&nbsp;<strong>Research Topic</strong><br />\r\n- Instant Messaging addiction in teenagers<br />\r\n●&nbsp;<strong>Demographics</strong><br />\r\n- 450&nbsp;<u>__&nbsp;<u>__21__</u>&nbsp;__</u>&nbsp;completed by random sample of middle school students, Jiangsu Province<br />\r\n●&nbsp;<strong>Scope</strong><br />\r\n- Does IM addiction exist?<br />\r\n- What are the symptoms?<br />\r\n- Can it be predicted?<br />\r\n- Does it affect schoolwork?<br />\r\n●&nbsp;<strong>4 Symptoms</strong><br />\r\n-&nbsp;<u>__&nbsp;</u><u><u>__22__</u></u><u>&nbsp;__</u><br />\r\n-&nbsp;<u>__&nbsp;</u><u><u>__23__</u></u><u>&nbsp;__</u><br />\r\n-&nbsp;<u>__&nbsp;</u><u><u>__24__</u></u><u>__</u><br />\r\n-&nbsp;<u>__&nbsp;<u>__25__</u>&nbsp;__</u><br />\r\n●&nbsp;<strong>Predictors of IM addiction</strong><br />\r\n-&nbsp;<u>__&nbsp;<u>__26__</u>&nbsp;__</u><br />\r\n-&nbsp;<u>__&nbsp;<u>__27__</u>&nbsp;__</u><br />\r\n- Note: high level users who are not addicts tend to use IM to chat with friends rather than<br />\r\n<u>__&nbsp;<u>__28__</u>&nbsp;__</u><br />\r\n●&nbsp;<strong>Conclusions</strong><br />\r\n- Differences exist between high use and addiction but both have&nbsp;<u>__&nbsp;<u>__29__</u>&nbsp;__</u>&nbsp;effect on academic scores.<br />\r\n● Recommendations<br />\r\n- Parents ought to take notice of teenagers&#39; IM usage and offer suitable&nbsp;<u>__&nbsp;<u>__30__</u>&nbsp;__</u>&nbsp;and control their use of IM.</p>\r\n</div></div>', NULL, 1.00, 'QUESTIONNAIRES', 'fill_in', 3),
(505, 0, 99, 0, 0, 22, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'LOSS OF CONTROL', 'fill_in', 3),
(506, 0, 99, 0, 0, 23, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'PREOCCUPATION', 'fill_in', 3),
(507, 0, 99, 0, 0, 24, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'LOSS OF RELATIONSHIPS', 'fill_in', 3),
(508, 0, 99, 0, 0, 25, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'ESCAPE', 'fill_in', 3),
(509, 0, 99, 0, 0, 26, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'SHYNESS', 'fill_in', 3),
(510, 0, 99, 0, 0, 27, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'ALIENATION', 'fill_in', 3),
(511, 0, 99, 0, 0, 28, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'STRANGERS', 'fill_in', 3),
(512, 0, 99, 0, 0, 29, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'NEGATIVE', 'fill_in', 3),
(513, 0, 99, 0, 0, 30, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'GUIDANCE', 'fill_in', 3),
(516, 0, 93, 0, 0, 23, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Complete the notes below. Write ONE WORD ONLY for each answer.</p>\r\n\r\n<p><strong>Reclaiming urban rivers</strong></p>\r\n\r\n<p><strong>Historical background</strong></p>\r\n\r\n<p>● Nearly all major cities were built on a river.</p>\r\n\r\n<p>● Rivers were traditionally used by city dwellers for transport, fishing and recreation.</p>\r\n\r\n<p>● Industrial development and rising populations later led to:</p>\r\n\r\n<ul>\r\n	<li>more sewage from houses being discharged into the river</li>\r\n	<li>pollution from (23) .................. on the river bank.</li>\r\n</ul>\r\n\r\n<p>● In 1957, the River Thames in London was declared biologically (24)..................</p>\r\n\r\n<p><strong>Recent improvements</strong></p>\r\n\r\n<p>● Seals and even a (25) .................. have been seen in the River Thames.</p>\r\n\r\n<p>● Riverside warehouses are converted to restaurants and (26) ..................</p>\r\n\r\n<p>● In Los Angeles, there are plans to:</p>\r\n\r\n<ul>\r\n	<li>build a riverside (27) ..................</li>\r\n	<li>display (28) .................. projects</li>\r\n</ul>\r\n\r\n<p>● In Paris, (29) .................. are created on the sides of the river every summer.</p>\r\n\r\n<p><strong>Transport possibilities</strong></p>\r\n\r\n<p>● Over 2 billion passengers already travel by (30) ..................&nbsp;in cities around the world.</p>\r\n\r\n<p>&nbsp;</p>\r\n</div></div>', NULL, 1.00, 'all', 'fill_in', 3),
(517, 0, 93, 0, 0, 24, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'the', 'fill_in', 3),
(518, 0, 93, 0, 0, 25, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'table', 'fill_in', 3),
(519, 0, 93, 0, 0, 26, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'recycled', 'fill_in', 3),
(520, 0, 93, 0, 0, 27, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'emphasis', 'fill_in', 3),
(521, 0, 93, 0, 0, 28, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'major', 'fill_in', 3),
(522, 0, 93, 0, 0, 29, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'built', 'fill_in', 3),
(523, 0, 93, 0, 0, 30, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'river', 'fill_in', 3),
(524, 0, 100, 0, 0, 31, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Heather says pottery differs from other art forms because</p>\r\n\r\n<p>A. It lasts longer in the ground.</p>\r\n\r\n<p>B. It is practiced by more people.</p>\r\n\r\n<p>C. It can be repaired more easily.</p>\r\n</div></div>', NULL, 1.00, 'B', 'multiple_choice', 3),
(525, 0, 100, 0, 0, 32, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Archaeologists sometimes identify the use of ancient pottery from</p>\r\n\r\n<p>A. The clay it was made with.</p>\r\n\r\n<p>B. The marks that are on it.</p>\r\n\r\n<p>C. The basic shape of it.</p>\r\n</div></div>', NULL, 1.00, 'A', 'multiple_choice', 3),
(527, 0, 100, 0, 0, 33, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>What does Heather value most about being a potter?</p>\r\n\r\n<p>A. Its calming effect.</p>\r\n\r\n<p>B. Its messy nature.</p>\r\n\r\n<p>C. Its physical benefits.</p>\r\n</div></div>', NULL, 1.00, 'B', 'multiple_choice', 3),
(528, 0, 100, 0, 0, 34, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Some people join Heather&#39;s pottery class because they want to</p>\r\n\r\n<p>A. Create an item that looks very old.</p>\r\n\r\n<p>B. Find something that they are good at.</p>\r\n\r\n<p>C. Make something that will outlive them.</p>\r\n</div></div>', NULL, 1.00, 'C', 'multiple_choice', 3),
(529, 0, 100, 0, 0, 35, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Most of the visitors to Adelman Pottery</p>\r\n\r\n<p>A. Bring friends to join courses.</p>\r\n\r\n<p>B. Have never made a pot before.</p>\r\n\r\n<p>C. Try to learn techniques too quickly.</p>\r\n</div></div>', NULL, 1.00, 'A', 'multiple_choice', 3),
(530, 0, 100, 0, 0, 36, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Heather reminds her visitors that they should</p>\r\n\r\n<p>A. Put on their aprons.</p>\r\n\r\n<p>B. Change their clothes.</p>\r\n\r\n<p>C. Take off their jewellery.</p>\r\n</div></div>', NULL, 1.00, 'B', 'multiple_choice', 3),
(531, 0, 100, 0, 0, 37, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Choose TWO letters, A-E.<br />\r\nWhich TWO things does Heather explain about kilns?<br />\r\nA. What their function is.<br />\r\nB. When they were invented.<br />\r\nC. Ways of keeping them safe.<br />\r\nD. Where to put one in your home.<br />\r\nE. What some people use instead of one.</p>\r\n</div></div>', NULL, 1.00, 'A | E', 'fill_in', 3),
(532, 0, 100, 0, 0, 38, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'E | A', 'fill_in', 3),
(533, 0, 100, 0, 0, 39, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Choose TWO letters, A-E.<br />\r\nWhich TWO points does Heather make about a potter&#39;s tools?<br />\r\nA. Some are hard to hold.<br />\r\nB. Some are worth buying.<br />\r\nC. Some are essential items.<br />\r\nD. Some have memorable names.<br />\r\nE. Some are available for use by participants.</p>\r\n</div></div>', NULL, 1.00, 'B | D', 'fill_in', 3),
(534, 0, 100, 0, 0, 40, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'B | D', 'fill_in', 3),
(535, 0, 101, 0, 0, 31, '<div class=\'wrapper-cau-hoi-thi\'><div class=\'lbl-noi-dung-tong\'><p>Complete the notes below. Write ONE WORD ONLY for each answer.</p>\r\n\r\n<p><strong>Developing food trends</strong></p>\r\n\r\n<p>● The growth in interest in food fashions started with (31) ................. of food being shared on social media.</p>\r\n\r\n<p>● The UK food industry is constantly developing products which are new or different.</p>\r\n\r\n<p>● Influencers on social media become &#39;ambassadors&#39; for a brand.</p>\r\n\r\n<ul>\r\n	<li>Sales of (32) ................. food brands have grown rapidly this way.</li>\r\n</ul>\r\n\r\n<p>● Supermarkets track demand for ingredients on social media.</p>\r\n\r\n<ul>\r\n	<li>Famous (33) ................. are influential.</li>\r\n</ul>\r\n\r\n<p><strong>Marketing campaigns</strong></p>\r\n\r\n<p>● The avocado:</p>\r\n\r\n<ul>\r\n	<li>(34) ................. were invited to visit growers in South Africa.</li>\r\n	<li>Advertising focused on its (35) ................. benefits.</li>\r\n</ul>\r\n\r\n<p>● Oat milk:</p>\r\n\r\n<ul>\r\n	<li>A Swedish brand&#39;s media campaign received publicity by upsetting competitors.</li>\r\n	<li>Promotion in the USA through (36) ................. shops reduced the need for advertising.</li>\r\n	<li>It appealed to consumers who are concerned about the (37) ..............</li>\r\n</ul>\r\n\r\n<p>● Norwegian skrei:</p>\r\n\r\n<ul>\r\n	<li>has helped strengthen the (38) ................. of Norwegian seafood.</li>\r\n</ul>\r\n\r\n<p><strong>Ethical concerns</strong></p>\r\n\r\n<p>● Quinoa:</p>\r\n\r\n<ul>\r\n	<li>Its success led to an increase in its (39) .................</li>\r\n	<li>Overuse of resources resulted in poor quality (4\r\n	<p>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>\r\n	0) .................</li>\r\n</ul>\r\n</div></div>', NULL, 1.00, 'will', 'fill_in', 3),
(536, 0, 101, 0, 0, 32, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'below', 'fill_in', 3),
(537, 0, 101, 0, 0, 33, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'help', 'fill_in', 3),
(538, 0, 101, 0, 0, 34, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'milk', 'fill_in', 3),
(539, 0, 101, 0, 0, 35, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'campaign', 'fill_in', 3),
(540, 0, 101, 0, 0, 36, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'avocado', 'fill_in', 3),
(541, 0, 101, 0, 0, 37, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'benefit', 'fill_in', 3),
(542, 0, 101, 0, 0, 38, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'visit', 'fill_in', 3),
(543, 0, 101, 0, 0, 39, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'go', 'fill_in', 3),
(544, 0, 101, 0, 0, 40, '<div class=\'wrapper-cau-hoi-thi\'></div>', NULL, 1.00, 'what', 'fill_in', 3);

-- --------------------------------------------------------

--
-- Table structure for table `chinhanh`
--

CREATE TABLE `chinhanh` (
  `id` int(11) NOT NULL,
  `ten` varchar(255) NOT NULL,
  `dia_chi` varchar(500) NOT NULL,
  `hotline` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `trang_thai` tinyint(1) DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chinhanh`
--

INSERT INTO `chinhanh` (`id`, `ten`, `dia_chi`, `hotline`, `email`, `trang_thai`, `created_at`) VALUES
(1, 'Cơ sở Hải Phòng', '129 Trần Nguyên Hãn, Lê Chân, Hải Phòng', '0225 629 1888', 'hp@ielts-fighter.com', 1, '2026-06-09 09:27:08'),
(2, 'Cơ sở Cầu Giấy', '44 Trần Quốc Hoàn, Cầu Giấy, Hà Nội', '0246 686 2804', 'hn.caugiay@ielts-fighter.com', 1, '2026-06-09 09:27:08'),
(3, 'Cơ sở Quận 10', '350 Đường 3/2, Phường 12, Quận 10, TP.HCM', '0286 657 5781', 'hcm.q10@ielts-fighter.com', 1, '2026-06-09 09:27:08');

-- --------------------------------------------------------

--
-- Table structure for table `chi_tiet_ket_qua`
--

CREATE TABLE `chi_tiet_ket_qua` (
  `id` int(11) NOT NULL,
  `ket_qua_id` int(11) NOT NULL,
  `cau_hoi_id` int(11) NOT NULL,
  `bai_lam_text` text DEFAULT NULL,
  `file_ghi_am` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `chi_tiet_ket_qua`
--

INSERT INTO `chi_tiet_ket_qua` (`id`, `ket_qua_id`, `cau_hoi_id`, `bai_lam_text`, `file_ghi_am`) VALUES
(47, 31, 94, 'a', NULL),
(48, 31, 95, 'b', NULL),
(49, 31, 96, 'c', NULL),
(50, 31, 97, 'd', NULL),
(51, 31, 98, '', '/uploads/audio/audio_98_1780298229.webm'),
(52, 32, 99, 'a', NULL),
(53, 32, 101, 'b', NULL),
(54, 33, 99, 'a', NULL),
(55, 33, 101, 'b', NULL),
(56, 34, 99, 'a', NULL),
(57, 34, 101, 'b', NULL),
(58, 35, 94, 'a', NULL),
(59, 35, 95, 'b', NULL),
(60, 35, 96, 'c', NULL),
(61, 35, 97, 'd', NULL),
(62, 35, 98, '', '/uploads/audio/audio_98_1780299173.webm'),
(63, 36, 58, 'a', NULL),
(64, 36, 59, 'd', NULL),
(65, 36, 60, 's', NULL),
(66, 36, 61, '', NULL),
(67, 36, 62, '', NULL),
(68, 36, 63, '', NULL),
(69, 36, 64, '', NULL),
(70, 36, 65, '', NULL),
(71, 36, 66, '', NULL),
(72, 37, 94, 'a', NULL),
(73, 37, 95, 'b', NULL),
(74, 37, 96, 'c', NULL),
(75, 37, 97, 'd', NULL),
(76, 37, 98, '', '/uploads/audio/audio_98_1780333114.webm'),
(77, 38, 102, 'A', NULL),
(78, 39, 99, 'a', NULL),
(79, 39, 101, 'b', NULL),
(80, 40, 99, 'a', NULL),
(81, 40, 101, 'b', NULL),
(82, 41, 94, 'a', NULL),
(83, 41, 95, 'b', NULL),
(84, 41, 96, '', NULL),
(85, 41, 97, 'd', NULL),
(86, 41, 98, '', '/uploads/audio/audio_98_1780334998.webm'),
(87, 42, 94, 'a', NULL),
(88, 42, 95, 'b', NULL),
(89, 42, 96, '', NULL),
(90, 42, 97, 'd', NULL),
(91, 42, 98, '', '/uploads/audio/audio_98_1780335131.webm'),
(92, 43, 103, 'Nowadays, information technology allow many people to do their work from home. This way has allowed them to do their duties from their homes. This essay will examine the advantages and disadvantages of working remotely from home.\r\n\r\nOn the one hand, there are many advantages of working remotely from home. First, it saves time. People will not be late to work. Also, they can spend more time with their families. Second, it saves transport costs. For example, people who have their own car will save money on fuel. People who don\'t have car save money on taxis or buses. Finally, it is more comfortable to work from home. They don\'t have to wake up early to get ready for work. Add to this, it make them feel less stressful.\r\n\r\nOn the other hand, there are some disadvantages of working remotely from home. First, people will be less social. For example, they are not going to meet their office friends. Moreover, they are not going to enjoy the meal after the hard work together. Second, at home they will be distracted by their family members. It may be noisy if they have children. In addition, they may use their phones and forget about work. Lastly, there may be technical issues. For example, the internet may cut off at any time. The computer may break down.\r\n\r\nIn conclusion, it is clear that working from home has both advantages and disadvantages. Although it saves time and money, social problems cannot be ignored.  However, people should find a balance to be successful.', NULL),
(93, 44, 103, 'Nowadays, information technology allow many people to do their work from home. This way has allowed them to do their duties from their homes. This essay will examine the advantages and disadvantages of working remotely from home.\r\n\r\nOn the one hand, there are many advantages of working remotely from home. First, it saves time. People will not be late to work. Also, they can spend more time with their families. Second, it saves transport costs. For example, people who have their own car will save money on fuel. People who don\'t have car save money on taxis or buses. Finally, it is more comfortable to work from home. They don\'t have to wake up early to get ready for work. Add to this, it make them feel less stressful.\r\n\r\nOn the other hand, there are some disadvantages of working remotely from home. First, people will be less social. For example, they are not going to meet their office friends. Moreover, they are not going to enjoy the meal after the hard work together. Second, at home they will be distracted by their family members. It may be noisy if they have children. In addition, they may use their phones and forget about work. Lastly, there may be technical issues. For example, the internet may cut off at any time. The computer may break down.\r\n\r\nIn conclusion, it is clear that working from home has both advantages and disadvantages. Although it saves time and money, social problems cannot be ignored.  However, people should find a balance to be successful.', NULL),
(94, 45, 103, 'Nowadays, information technology allow many people to do their work from home. This way has allowed them to do their duties from their homes. This essay will examine the advantages and disadvantages of working remotely from home.\r\n\r\nOn the one hand, there are many advantages of working remotely from home. First, it saves time. People will not be late to work. Also, they can spend more time with their families. Second, it saves transport costs. For example, people who have their own car will save money on fuel. People who don\'t have car save money on taxis or buses. Finally, it is more comfortable to work from home. They don\'t have to wake up early to get ready for work. Add to this, it make them feel less stressful.\r\n\r\nOn the other hand, there are some disadvantages of working remotely from home. First, people will be less social. For example, they are not going to meet their office friends. Moreover, they are not going to enjoy the meal after the hard work together. Second, at home they will be distracted by their family members. It may be noisy if they have children. In addition, they may use their phones and forget about work. Lastly, there may be technical issues. For example, the internet may cut off at any time. The computer may break down.\r\n\r\nIn conclusion, it is clear that working from home has both advantages and disadvantages. Although it saves time and money, social problems cannot be ignored.  However, people should find a balance to be successful.', NULL),
(95, 46, 58, '', NULL),
(96, 46, 59, '', NULL),
(97, 46, 60, '', NULL),
(98, 46, 61, '', NULL),
(99, 46, 62, '', NULL),
(100, 46, 63, '', NULL),
(101, 46, 64, '', NULL),
(102, 46, 65, '', NULL),
(103, 46, 66, '', NULL),
(104, 48, 330, '', NULL),
(105, 48, 331, '', NULL),
(106, 48, 332, '', NULL),
(107, 48, 333, '', NULL),
(108, 49, 336, '', NULL),
(109, 49, 337, '', NULL),
(110, 49, 338, '', NULL),
(111, 49, 340, '', NULL),
(112, 49, 341, '', NULL),
(113, 49, 342, '', NULL),
(114, 49, 343, '', NULL),
(115, 49, 344, '', NULL),
(116, 49, 345, '', NULL),
(117, 49, 346, '', NULL),
(118, 49, 347, '', NULL),
(119, 49, 348, '', NULL),
(120, 49, 350, '', NULL),
(121, 49, 351, '', NULL),
(122, 49, 352, '', NULL),
(123, 49, 353, '', NULL),
(124, 49, 354, '', NULL),
(125, 49, 355, '', NULL),
(126, 49, 356, '', NULL),
(127, 49, 357, '', NULL),
(128, 49, 358, '', NULL),
(129, 49, 359, '', NULL),
(130, 49, 360, '', NULL),
(131, 49, 361, '', NULL),
(132, 49, 362, '', NULL),
(133, 49, 363, '', NULL),
(134, 49, 364, '', NULL),
(135, 50, 365, '', NULL),
(136, 50, 366, '', NULL),
(137, 50, 367, '', NULL),
(138, 50, 368, '', NULL),
(139, 50, 369, '', NULL),
(140, 50, 370, '', NULL),
(141, 50, 371, '', NULL),
(142, 50, 372, '', NULL),
(143, 50, 373, '', NULL),
(144, 50, 374, '', NULL),
(145, 50, 375, '', NULL),
(146, 50, 376, '', NULL),
(147, 50, 377, '', NULL),
(148, 50, 378, '', NULL),
(149, 50, 379, '', NULL),
(150, 50, 380, '', NULL),
(151, 50, 381, '', NULL),
(152, 50, 382, '', NULL),
(153, 50, 383, '', NULL),
(154, 51, 384, 'The chart illustrates the average daily minimum and maximum levels of air pollutants in four cities in 2000.\r\n\r\nOverall, the level of air pollution was different among the four cities. One city had the highest maximum pollution level, while another city recorded the lowest figures for both minimum and maximum levels.\r\n\r\nIn detail, City A experienced the highest amount of air pollutants during the year. Its maximum level was much higher than the other cities, although the minimum level was moderate. City B and City C showed similar pollution figures, with small differences between their minimum and maximum levels. This means that air quality in these two cities was relatively stable throughout the year.\r\n\r\nOn the other hand, City D had the cleanest air among the four cities. Both the minimum and maximum pollution levels were lower than those in the other cities. In general, the chart shows that some cities faced serious air pollution problems in 2000, while others had better air quality and lower pollutant levels.', NULL),
(155, 51, 385, 'Nowadays, many universities provide online courses instead of traditional classes on campus. In my opinion, this is a positive development because it gives students more flexibility and helps them save time and money.\r\n\r\nFirst of all, online learning is very convenient for students. They can study anywhere with an internet connection, so they do not need to travel to school every day. This is especially helpful for students who live far from universities or have part-time jobs. In addition, students can manage their schedules more easily and learn at their own speed.\r\n\r\nAnother advantage is that online courses can reduce costs. Students may spend less money on transportation, accommodation, and printed materials. Universities can also reach more learners from different places through online education.\r\n\r\nHowever, online learning also has some disadvantages. Students may feel less motivated because they study alone at home. They also have fewer chances to communicate directly with teachers and classmates. Moreover, some courses that require practical training are more effective in face-to-face classes.\r\n\r\nIn conclusion, although online courses have a few drawbacks, I believe they are a positive development because they provide flexibility, save costs, and make education more accessible to many people.', NULL),
(156, 52, 384, 'The chart illustrates the average daily minimum and maximum levels of air pollutants in four cities in 2000.\r\n\r\nOverall, the level of air pollution was different among the four cities. One city had the highest maximum pollution level, while another city recorded the lowest figures for both minimum and maximum levels.\r\n\r\nIn detail, City A experienced the highest amount of air pollutants during the year. Its maximum level was much higher than the other cities, although the minimum level was moderate. City B and City C showed similar pollution figures, with small differences between their minimum and maximum levels. This means that air quality in these two cities was relatively stable throughout the year.\r\n\r\nOn the other hand, City D had the cleanest air among the four cities. Both the minimum and maximum pollution levels were lower than those in the other cities. In general, the chart shows that some cities faced serious air pollution problems in 2000, while others had better air quality and lower pollutant levels.', NULL),
(157, 52, 385, 'Nowadays, many universities provide online courses instead of traditional classes on campus. In my opinion, this is a positive development because it gives students more flexibility and helps them save time and money.\r\n\r\nFirst of all, online learning is very convenient for students. They can study anywhere with an internet connection, so they do not need to travel to school every day. This is especially helpful for students who live far from universities or have part-time jobs. In addition, students can manage their schedules more easily and learn at their own speed.\r\n\r\nAnother advantage is that online courses can reduce costs. Students may spend less money on transportation, accommodation, and printed materials. Universities can also reach more learners from different places through online education.\r\n\r\nHowever, online learning also has some disadvantages. Students may feel less motivated because they study alone at home. They also have fewer chances to communicate directly with teachers and classmates. Moreover, some courses that require practical training are more effective in face-to-face classes.\r\n\r\nIn conclusion, although online courses have a few drawbacks, I believe they are a positive development because they provide flexibility, save costs, and make education more accessible to many people.', NULL),
(158, 53, 384, 'The chart illustrates the average daily minimum and maximum levels of air pollutants in four cities in 2000.\r\n\r\nOverall, the level of air pollution was different among the four cities. One city had the highest maximum pollution level, while another city recorded the lowest figures for both minimum and maximum levels.\r\n\r\nIn detail, City A experienced the highest amount of air pollutants during the year. Its maximum level was much higher than the other cities, although the minimum level was moderate. City B and City C showed similar pollution figures, with small differences between their minimum and maximum levels. This means that air quality in these two cities was relatively stable throughout the year.\r\n\r\nOn the other hand, City D had the cleanest air among the four cities. Both the minimum and maximum pollution levels were lower than those in the other cities. In general, the chart shows that some cities faced serious air pollution problems in 2000, while others had better air quality and lower pollutant levels.', NULL),
(159, 53, 385, 'Nowadays, many universities provide online courses instead of traditional classes on campus. In my opinion, this is a positive development because it gives students more flexibility and helps them save time and money.\r\n\r\nFirst of all, online learning is very convenient for students. They can study anywhere with an internet connection, so they do not need to travel to school every day. This is especially helpful for students who live far from universities or have part-time jobs. In addition, students can manage their schedules more easily and learn at their own speed.\r\n\r\nAnother advantage is that online courses can reduce costs. Students may spend less money on transportation, accommodation, and printed materials. Universities can also reach more learners from different places through online education.\r\n\r\nHowever, online learning also has some disadvantages. Students may feel less motivated because they study alone at home. They also have fewer chances to communicate directly with teachers and classmates. Moreover, some courses that require practical training are more effective in face-to-face classes.\r\n\r\nIn conclusion, although online courses have a few drawbacks, I believe they are a positive development because they provide flexibility, save costs, and make education more accessible to many people.', NULL),
(160, 54, 384, 'The chart illustrates the average daily minimum and maximum levels of air pollutants in four cities in 2000.\r\n\r\nOverall, the level of air pollution was different among the four cities. One city had the highest maximum pollution level, while another city recorded the lowest figures for both minimum and maximum levels.\r\n\r\nIn detail, City A experienced the highest amount of air pollutants during the year. Its maximum level was much higher than the other cities, although the minimum level was moderate. City B and City C showed similar pollution figures, with small differences between their minimum and maximum levels. This means that air quality in these two cities was relatively stable throughout the year.\r\n\r\nOn the other hand, City D had the cleanest air among the four cities. Both the minimum and maximum pollution levels were lower than those in the other cities. In general, the chart shows that some cities faced serious air pollution problems in 2000, while others had better air quality and lower pollutant levels.', NULL),
(161, 54, 385, 'Nowadays, many universities provide online courses instead of traditional classes on campus. In my opinion, this is a positive development because it gives students more flexibility and helps them save time and money.\r\n\r\nFirst of all, online learning is very convenient for students. They can study anywhere with an internet connection, so they do not need to travel to school every day. This is especially helpful for students who live far from universities or have part-time jobs. In addition, students can manage their schedules more easily and learn at their own speed.\r\n\r\nAnother advantage is that online courses can reduce costs. Students may spend less money on transportation, accommodation, and printed materials. Universities can also reach more learners from different places through online education.\r\n\r\nHowever, online learning also has some disadvantages. Students may feel less motivated because they study alone at home. They also have fewer chances to communicate directly with teachers and classmates. Moreover, some courses that require practical training are more effective in face-to-face classes.\r\n\r\nIn conclusion, although online courses have a few drawbacks, I believe they are a positive development because they provide flexibility, save costs, and make education more accessible to many people.', NULL),
(162, 55, 387, '', '/uploads/audio/audio_387_1780922965.webm'),
(163, 55, 388, '', '/uploads/audio/audio_388_1780922965.webm'),
(164, 55, 389, '', '/uploads/audio/audio_389_1780922965.webm'),
(165, 55, 390, '', '/uploads/audio/audio_390_1780922965.webm'),
(166, 56, 387, '', '/uploads/audio/audio_387_1780931721.webm'),
(167, 56, 388, '', '/uploads/audio/audio_388_1780931721.webm'),
(168, 56, 389, '', '/uploads/audio/audio_389_1780931721.webm'),
(169, 56, 390, '', '/uploads/audio/audio_390_1780931721.webm'),
(170, 57, 365, 'SYLVIA', NULL),
(171, 57, 366, 'ENGLAND', NULL),
(172, 57, 367, '', NULL),
(173, 57, 368, '2', NULL),
(174, 57, 369, 'HOLIDAY', NULL),
(175, 57, 370, 'APARTMENT', NULL),
(176, 57, 371, '', NULL),
(177, 57, 372, 'M1', NULL),
(178, 57, 373, '', NULL),
(179, 57, 374, '1500', NULL),
(180, 57, 375, 'B', NULL),
(181, 57, 376, 'A', NULL),
(182, 57, 377, 'A', NULL),
(183, 57, 378, 'C', NULL),
(184, 57, 379, 'TRAMPING', NULL),
(185, 57, 380, 'WALKS', NULL),
(186, 57, 381, '', NULL),
(187, 57, 382, 'VARIABLE', NULL),
(188, 57, 383, '', NULL),
(189, 58, 391, 'a', NULL),
(190, 59, 392, 'a [KHÁCH VÃNG LAI - Họ tên: Hoàng Anh | SĐT: 0348294976 | Năm sinh: 2003]', NULL),
(191, 59, 393, 'c', NULL),
(192, 59, 394, 'd', NULL),
(193, 59, 395, 'e', NULL),
(194, 59, 396, 'r', NULL),
(195, 59, 397, 'f', NULL),
(196, 59, 398, 'g', NULL),
(197, 59, 399, 'd', NULL),
(198, 59, 400, 'a', NULL),
(199, 59, 401, 's', NULL),
(200, 59, 402, 'c', NULL),
(201, 59, 403, 'd', NULL),
(202, 59, 404, 'ư', NULL),
(203, 59, 405, 'e', NULL),
(204, 60, 392, 'a', NULL),
(205, 60, 393, 'a', NULL),
(206, 60, 394, 'a', NULL),
(207, 60, 395, 'a', NULL),
(208, 60, 396, 'a', NULL),
(209, 60, 397, 'a', NULL),
(210, 60, 398, 'a', NULL),
(211, 60, 399, 'a', NULL),
(212, 60, 400, 'a', NULL),
(213, 60, 401, 'a', NULL),
(214, 60, 402, 'a', NULL),
(215, 60, 403, 'a', NULL),
(216, 60, 404, 'a', NULL),
(217, 60, 405, '', NULL),
(218, 61, 417, 'A', NULL),
(219, 62, 418, 'A', NULL),
(220, 63, 417, 'A', NULL),
(221, 64, 417, 'A', NULL),
(222, 65, 417, 'A', NULL),
(223, 66, 418, 'A', NULL),
(224, 67, 484, 'a', NULL),
(225, 67, 485, '', NULL),
(226, 67, 486, '', NULL),
(227, 67, 487, '', NULL),
(228, 67, 488, '', NULL),
(229, 67, 489, '', NULL),
(230, 67, 490, '', NULL),
(231, 67, 491, '', NULL),
(232, 67, 492, '', NULL),
(233, 67, 493, '', NULL),
(234, 67, 494, '', NULL),
(235, 67, 495, '', NULL),
(236, 67, 496, '', NULL),
(237, 67, 497, '', NULL),
(238, 67, 498, '', NULL),
(239, 67, 499, '', NULL),
(240, 67, 500, '', NULL),
(241, 67, 501, '', NULL),
(242, 67, 502, '', NULL),
(243, 67, 503, '', NULL),
(244, 67, 504, '', NULL),
(245, 67, 505, '', NULL),
(246, 67, 506, '', NULL),
(247, 67, 507, '', NULL),
(248, 67, 508, '', NULL),
(249, 67, 509, '', NULL),
(250, 67, 510, '', NULL),
(251, 67, 511, '', NULL),
(252, 67, 512, '', NULL),
(253, 67, 513, '', NULL),
(254, 67, 524, '', NULL),
(255, 67, 525, '', NULL),
(256, 67, 527, '', NULL),
(257, 67, 528, '', NULL),
(258, 67, 529, '', NULL),
(259, 67, 530, '', NULL),
(260, 67, 531, '', NULL),
(261, 67, 532, '', NULL),
(262, 67, 533, '', NULL),
(263, 67, 534, '', NULL),
(264, 68, 484, 'a', NULL),
(265, 68, 485, '', NULL),
(266, 68, 486, '', NULL),
(267, 68, 487, '', NULL),
(268, 68, 488, '', NULL),
(269, 68, 489, '', NULL),
(270, 68, 490, '', NULL),
(271, 68, 491, '', NULL),
(272, 68, 492, '', NULL),
(273, 68, 493, '', NULL),
(274, 68, 494, '', NULL),
(275, 68, 495, '', NULL),
(276, 68, 496, '', NULL),
(277, 68, 497, '', NULL),
(278, 68, 498, '', NULL),
(279, 68, 499, '', NULL),
(280, 68, 500, '', NULL),
(281, 68, 501, '', NULL),
(282, 68, 502, '', NULL),
(283, 68, 503, '', NULL),
(284, 68, 504, '', NULL),
(285, 68, 505, '', NULL),
(286, 68, 506, '', NULL),
(287, 68, 507, '', NULL),
(288, 68, 508, '', NULL),
(289, 68, 509, '', NULL),
(290, 68, 510, '', NULL),
(291, 68, 511, '', NULL),
(292, 68, 512, '', NULL),
(293, 68, 513, '', NULL),
(294, 68, 524, '', NULL),
(295, 68, 525, '', NULL),
(296, 68, 527, '', NULL),
(297, 68, 528, '', NULL),
(298, 68, 529, '', NULL),
(299, 68, 530, '', NULL),
(300, 68, 531, '', NULL),
(301, 68, 532, '', NULL),
(302, 68, 533, '', NULL),
(303, 68, 534, '', NULL),
(304, 69, 484, 'a', NULL),
(305, 69, 485, '', NULL),
(306, 69, 486, '', NULL),
(307, 69, 487, '', NULL),
(308, 69, 488, '', NULL),
(309, 69, 489, '', NULL),
(310, 69, 490, '', NULL),
(311, 69, 491, '', NULL),
(312, 69, 492, '', NULL),
(313, 69, 493, '', NULL),
(314, 69, 494, '', NULL),
(315, 69, 495, '', NULL),
(316, 69, 496, '', NULL),
(317, 69, 497, '', NULL),
(318, 69, 498, '', NULL),
(319, 69, 499, '', NULL),
(320, 69, 500, '', NULL),
(321, 69, 501, '', NULL),
(322, 69, 502, '', NULL),
(323, 69, 503, '', NULL),
(324, 69, 504, '', NULL),
(325, 69, 505, '', NULL),
(326, 69, 506, '', NULL),
(327, 69, 507, '', NULL),
(328, 69, 508, '', NULL),
(329, 69, 509, '', NULL),
(330, 69, 510, '', NULL),
(331, 69, 511, '', NULL),
(332, 69, 512, '', NULL),
(333, 69, 513, '', NULL),
(334, 69, 524, '', NULL),
(335, 69, 525, '', NULL),
(336, 69, 527, '', NULL),
(337, 69, 528, '', NULL),
(338, 69, 529, '', NULL),
(339, 69, 530, '', NULL),
(340, 69, 531, '', NULL),
(341, 69, 532, '', NULL),
(342, 69, 533, '', NULL),
(343, 69, 534, '', NULL),
(344, 70, 484, 'a', NULL),
(345, 70, 485, '', NULL),
(346, 70, 486, '', NULL),
(347, 70, 487, '', NULL),
(348, 70, 488, '', NULL),
(349, 70, 489, '', NULL),
(350, 70, 490, '', NULL),
(351, 70, 491, '', NULL),
(352, 70, 492, '', NULL),
(353, 70, 493, '', NULL),
(354, 70, 494, '', NULL),
(355, 70, 495, '', NULL),
(356, 70, 496, '', NULL),
(357, 70, 497, '', NULL),
(358, 70, 498, '', NULL),
(359, 70, 499, '', NULL),
(360, 70, 500, '', NULL),
(361, 70, 501, '', NULL),
(362, 70, 502, '', NULL),
(363, 70, 503, '', NULL),
(364, 70, 504, '', NULL),
(365, 70, 505, '', NULL),
(366, 70, 506, '', NULL),
(367, 70, 507, '', NULL),
(368, 70, 508, '', NULL),
(369, 70, 509, '', NULL),
(370, 70, 510, '', NULL),
(371, 70, 511, '', NULL),
(372, 70, 512, '', NULL),
(373, 70, 513, '', NULL),
(374, 70, 524, '', NULL),
(375, 70, 525, '', NULL),
(376, 70, 527, '', NULL),
(377, 70, 528, '', NULL),
(378, 70, 529, '', NULL),
(379, 70, 530, '', NULL),
(380, 70, 531, '', NULL),
(381, 70, 532, '', NULL),
(382, 70, 533, '', NULL),
(383, 70, 534, '', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `chucvu`
--

CREATE TABLE `chucvu` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chucvu`
--

INSERT INTO `chucvu` (`id`, `name`) VALUES
(1, 'Quản trị viên'),
(2, 'Giảng viên'),
(3, 'Nhân viên tư vấn');

-- --------------------------------------------------------

--
-- Table structure for table `danhmuc_chinh`
--

CREATE TABLE `danhmuc_chinh` (
  `id` int(11) NOT NULL,
  `ten_danhmuc` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danhmuc_chinh`
--

INSERT INTO `danhmuc_chinh` (`id`, `ten_danhmuc`) VALUES
(2, 'Reading'),
(3, 'Listening'),
(4, 'Writing'),
(5, 'Speaking');

-- --------------------------------------------------------

--
-- Table structure for table `danhmuc_chitiet`
--

CREATE TABLE `danhmuc_chitiet` (
  `id` int(11) NOT NULL,
  `danhmuc_chinh_id` int(11) NOT NULL,
  `ten_chitiet` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `danhmuc_chitiet`
--

INSERT INTO `danhmuc_chitiet` (`id`, `danhmuc_chinh_id`, `ten_chitiet`) VALUES
(3, 2, 'Full đề'),
(4, 2, 'Passage 1'),
(5, 2, 'Passage 2'),
(6, 2, 'Passage 3'),
(7, 3, 'Full đề'),
(8, 3, 'Part 1'),
(9, 3, 'Part 2'),
(10, 3, 'Part 3'),
(11, 3, 'Part 4'),
(12, 4, 'Full đề'),
(13, 4, 'Task 1'),
(14, 4, 'Task 2'),
(15, 5, 'Full đề'),
(16, 5, 'Part 1'),
(17, 5, 'Part 2'),
(18, 5, 'Part 3');

-- --------------------------------------------------------

--
-- Table structure for table `danh_gia_buoi_hoc`
--

CREATE TABLE `danh_gia_buoi_hoc` (
  `id` int(11) NOT NULL,
  `lichhoc_id` int(11) NOT NULL,
  `chu_de` varchar(255) DEFAULT NULL,
  `bai_tap` text DEFAULT NULL,
  `ghi_chu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `danh_gia_buoi_hoc`
--

INSERT INTO `danh_gia_buoi_hoc` (`id`, `lichhoc_id`, `chu_de`, `bai_tap`, `ghi_chu`) VALUES
(1, 6, 'Học nângc cao', 'ABA', ''),
(2, 9, 'GGGGG', 'HHHHHHH', ''),
(3, 13, 'Học nângc cao', 'Làm bài Writing', ''),
(5, 14, 'Học Listening', 'Làm bài Listening', ''),
(6, 15, 'Học sơ cấp', 'Làm bài Speaking', '');

-- --------------------------------------------------------

--
-- Table structure for table `dethi`
--

CREATE TABLE `dethi` (
  `id` int(11) NOT NULL,
  `tieu_de` varchar(255) NOT NULL,
  `ky_nang` varchar(50) NOT NULL,
  `level_id` int(11) DEFAULT NULL,
  `danhmuc_chitiet_id` int(11) DEFAULT NULL,
  `thoi_gian` int(11) DEFAULT 60,
  `loai_de_thi` varchar(50) NOT NULL DEFAULT 'Luyện tập',
  `duration` int(11) DEFAULT 60,
  `ngay_thi` date DEFAULT NULL,
  `ngay_tao` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `dethi`
--

INSERT INTO `dethi` (`id`, `tieu_de`, `ky_nang`, `level_id`, `danhmuc_chitiet_id`, `thoi_gian`, `loai_de_thi`, `duration`, `ngay_thi`, `ngay_tao`) VALUES
(71, 'ĐỀ THI GIỮA KỲ KHÓA PRE FOUDATION - READING', 'Reading', NULL, 3, 60, 'Kiểm tra cuối kỳ', 60, '2026-06-12', '2026-06-11 11:10:52'),
(72, 'ĐỀ THI KHÓA PRE FOUNDATION - LISTENING', 'Listening', NULL, 7, 30, 'Kiểm tra giữa kỳ', 60, '2026-06-19', '2026-06-11 11:24:12'),
(75, 'ĐỀ THI THỬ SỐ 1 - KỸ NĂNG READING ', 'Reading', NULL, 3, 60, 'Luyện tập', 60, NULL, '2026-06-12 06:24:19'),
(76, 'ĐỀ THI THỬ SỐ 1 - KỸ NĂNG LISTENING ', 'Listening', NULL, 7, 40, 'Luyện tập', 60, NULL, '2026-06-12 06:48:18');

-- --------------------------------------------------------

--
-- Table structure for table `diem_danh`
--

CREATE TABLE `diem_danh` (
  `id` int(11) NOT NULL,
  `lophoc_id` int(11) NOT NULL,
  `lichhoc_id` int(11) DEFAULT NULL,
  `hocvien_id` int(11) NOT NULL,
  `ngay_diem_danh` date NOT NULL,
  `trang_thai` varchar(20) NOT NULL,
  `ghi_chu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `diem_danh`
--

INSERT INTO `diem_danh` (`id`, `lophoc_id`, `lichhoc_id`, `hocvien_id`, `ngay_diem_danh`, `trang_thai`, `ghi_chu`) VALUES
(2, 2, NULL, 3, '2026-05-10', 'X', ''),
(6, 5, 6, 3, '2026-05-17', 'V', ''),
(9, 6, NULL, 5, '2026-05-25', 'V', ''),
(10, 6, NULL, 5, '2026-05-27', 'V', ''),
(11, 6, NULL, 5, '2026-05-29', 'M', 'Mưa'),
(12, 4, NULL, 3, '2026-06-01', 'V', ''),
(13, 7, 13, 8, '2026-05-26', 'V', ''),
(14, 7, 14, 8, '2026-05-28', 'V', ''),
(15, 7, 15, 8, '2026-05-30', 'X', ''),
(20, 5, 6, 1, '2026-05-17', 'V', ''),
(25, 5, 6, 2, '2026-05-17', 'V', ''),
(29, 7, 16, 8, '2026-05-31', 'V', ''),
(30, 7, 13, 32, '2026-05-26', 'V', ''),
(31, 7, 14, 32, '2026-05-28', 'V', ''),
(32, 7, 15, 32, '2026-05-30', 'V', ''),
(33, 7, 16, 32, '2026-05-31', 'X', ''),
(34, 7, 13, 72, '2026-05-26', 'V', ''),
(35, 7, 14, 72, '2026-05-28', 'V', ''),
(36, 7, 15, 72, '2026-05-30', 'V', ''),
(37, 7, 16, 72, '2026-05-31', 'X', ''),
(38, 7, 13, 112, '2026-05-26', 'V', ''),
(39, 7, 14, 112, '2026-05-28', 'V', ''),
(40, 7, 15, 112, '2026-05-30', 'V', ''),
(41, 7, 16, 112, '2026-05-31', 'V', ''),
(42, 7, 13, 71, '2026-05-26', 'V', ''),
(43, 7, 14, 71, '2026-05-28', 'V', ''),
(44, 7, 15, 71, '2026-05-30', 'V', ''),
(45, 7, 16, 71, '2026-05-31', 'V', ''),
(46, 7, 13, 111, '2026-05-26', 'V', ''),
(47, 7, 14, 111, '2026-05-28', 'V', ''),
(48, 7, 15, 111, '2026-05-30', 'V', ''),
(49, 7, 16, 111, '2026-05-31', 'V', ''),
(50, 7, 13, 31, '2026-05-26', 'V', ''),
(51, 7, 14, 31, '2026-05-28', 'V', ''),
(52, 7, 15, 31, '2026-05-30', 'V', ''),
(53, 7, 16, 31, '2026-05-31', 'V', ''),
(54, 7, 13, 34, '2026-05-26', 'X', ''),
(55, 7, 14, 34, '2026-05-28', 'V', ''),
(56, 7, 15, 34, '2026-05-30', 'V', ''),
(57, 7, 16, 34, '2026-05-31', 'V', ''),
(58, 7, 13, 114, '2026-05-26', 'V', ''),
(59, 7, 14, 114, '2026-05-28', 'V', ''),
(60, 7, 15, 114, '2026-05-30', 'V', ''),
(61, 7, 16, 114, '2026-05-31', 'V', ''),
(62, 7, 13, 74, '2026-05-26', 'V', ''),
(63, 7, 14, 74, '2026-05-28', 'V', ''),
(64, 7, 15, 74, '2026-05-30', 'V', ''),
(65, 7, 16, 74, '2026-05-31', 'M', ''),
(66, 7, 13, 35, '2026-05-26', 'V', ''),
(67, 7, 14, 35, '2026-05-28', 'V', ''),
(68, 7, 15, 35, '2026-05-30', 'V', ''),
(69, 7, 16, 35, '2026-05-31', 'V', ''),
(70, 7, 13, 75, '2026-05-26', 'V', ''),
(71, 7, 14, 75, '2026-05-28', 'V', ''),
(72, 7, 15, 75, '2026-05-30', 'X', ''),
(73, 7, 16, 75, '2026-05-31', 'V', ''),
(74, 7, 13, 115, '2026-05-26', 'V', ''),
(75, 7, 14, 115, '2026-05-28', 'V', ''),
(76, 7, 15, 115, '2026-05-30', 'V', ''),
(77, 7, 16, 115, '2026-05-31', 'V', ''),
(78, 7, 13, 33, '2026-05-26', 'V', ''),
(79, 7, 14, 33, '2026-05-28', 'M', ''),
(80, 7, 15, 33, '2026-05-30', 'V', ''),
(81, 7, 16, 33, '2026-05-31', 'V', ''),
(82, 7, 13, 113, '2026-05-26', 'V', ''),
(83, 7, 14, 113, '2026-05-28', 'V', ''),
(84, 7, 15, 113, '2026-05-30', 'V', ''),
(85, 7, 16, 113, '2026-05-31', 'V', ''),
(86, 7, 13, 73, '2026-05-26', 'V', ''),
(87, 7, 14, 73, '2026-05-28', 'V', ''),
(88, 7, 15, 73, '2026-05-30', 'V', ''),
(89, 7, 16, 73, '2026-05-31', 'V', ''),
(90, 6, 9, 108, '2026-05-25', 'V', ''),
(91, 6, 10, 108, '2026-05-27', 'V', ''),
(92, 6, 11, 108, '2026-05-29', 'V', ''),
(93, 6, 61, 108, '2026-06-09', 'V', ''),
(94, 6, 69, 108, '2026-06-11', 'V', ''),
(95, 6, 22, 108, '2026-06-13', 'V', ''),
(96, 6, 9, 28, '2026-05-25', 'V', ''),
(97, 6, 10, 28, '2026-05-27', 'V', ''),
(98, 6, 11, 28, '2026-05-29', 'M', ''),
(99, 6, 61, 28, '2026-06-09', 'V', ''),
(100, 6, 69, 28, '2026-06-11', 'V', ''),
(101, 6, 22, 28, '2026-06-13', 'V', ''),
(102, 6, 9, 68, '2026-05-25', 'V', ''),
(103, 6, 10, 68, '2026-05-27', 'V', ''),
(104, 6, 11, 68, '2026-05-29', 'V', ''),
(105, 6, 61, 68, '2026-06-09', 'V', ''),
(106, 6, 69, 68, '2026-06-11', 'V', ''),
(107, 6, 9, 30, '2026-05-25', 'V', ''),
(108, 6, 10, 30, '2026-05-27', 'V', ''),
(109, 6, 11, 30, '2026-05-29', 'V', ''),
(110, 6, 61, 30, '2026-06-09', 'M', ''),
(111, 6, 69, 30, '2026-06-11', 'V', ''),
(112, 6, 9, 70, '2026-05-25', 'V', ''),
(113, 6, 10, 70, '2026-05-27', 'V', ''),
(114, 6, 11, 70, '2026-05-29', 'V', ''),
(115, 6, 61, 70, '2026-06-09', 'M', ''),
(116, 6, 69, 70, '2026-06-11', 'V', ''),
(117, 6, 9, 110, '2026-05-25', 'V', ''),
(118, 6, 10, 110, '2026-05-27', 'V', ''),
(119, 6, 11, 110, '2026-05-29', 'V', ''),
(120, 6, 69, 110, '2026-06-11', 'X', ''),
(121, 6, 9, 109, '2026-05-25', 'V', ''),
(122, 6, 10, 109, '2026-05-27', 'V', ''),
(123, 6, 11, 109, '2026-05-29', 'X', ''),
(124, 6, 61, 109, '2026-06-09', 'V', ''),
(125, 6, 69, 109, '2026-06-11', 'V', ''),
(126, 6, 9, 69, '2026-05-25', 'V', ''),
(127, 6, 10, 69, '2026-05-27', 'V', ''),
(128, 6, 11, 69, '2026-05-29', 'V', ''),
(129, 6, 61, 69, '2026-06-09', 'V', ''),
(130, 6, 69, 69, '2026-06-11', 'V', ''),
(131, 6, 9, 29, '2026-05-25', 'V', ''),
(132, 6, 10, 29, '2026-05-27', 'V', ''),
(133, 6, 11, 29, '2026-05-29', 'V', ''),
(134, 6, 61, 29, '2026-06-09', 'V', ''),
(135, 6, 69, 29, '2026-06-11', 'V', ''),
(136, 6, 9, 26, '2026-05-25', 'V', ''),
(137, 6, 10, 26, '2026-05-27', 'V', ''),
(138, 6, 11, 26, '2026-05-29', 'V', ''),
(139, 6, 61, 26, '2026-06-09', 'V', ''),
(140, 6, 69, 26, '2026-06-11', 'V', ''),
(141, 6, 9, 66, '2026-05-25', 'V', ''),
(142, 6, 10, 66, '2026-05-27', 'V', ''),
(143, 6, 11, 66, '2026-05-29', 'V', ''),
(144, 6, 61, 66, '2026-06-09', 'V', ''),
(145, 6, 69, 66, '2026-06-11', 'V', ''),
(146, 6, 9, 106, '2026-05-25', 'V', ''),
(147, 6, 10, 106, '2026-05-27', 'V', ''),
(148, 6, 11, 106, '2026-05-29', 'V', ''),
(149, 6, 61, 106, '2026-06-09', 'V', ''),
(150, 6, 69, 106, '2026-06-11', 'V', ''),
(151, 6, 9, 27, '2026-05-25', 'V', ''),
(152, 6, 10, 27, '2026-05-27', 'V', ''),
(153, 6, 11, 27, '2026-05-29', 'V', ''),
(154, 6, 61, 27, '2026-06-09', 'V', ''),
(155, 6, 69, 27, '2026-06-11', 'M', ''),
(156, 6, 9, 107, '2026-05-25', 'V', ''),
(157, 6, 10, 107, '2026-05-27', 'V', ''),
(158, 6, 11, 107, '2026-05-29', 'V', ''),
(159, 6, 61, 107, '2026-06-09', 'V', ''),
(160, 6, 69, 107, '2026-06-11', 'V', ''),
(161, 6, 9, 67, '2026-05-25', 'V', ''),
(162, 6, 10, 67, '2026-05-27', 'V', ''),
(163, 6, 11, 67, '2026-05-29', 'V', ''),
(164, 6, 61, 67, '2026-06-09', 'V', ''),
(165, 6, 69, 67, '2026-06-11', 'V', ''),
(166, 5, 6, 22, '2026-05-17', 'V', ''),
(167, 5, 7, 22, '2026-05-19', 'V', ''),
(168, 5, 8, 22, '2026-05-21', 'V', ''),
(169, 5, 6, 102, '2026-05-17', 'V', ''),
(170, 5, 7, 102, '2026-05-19', 'M', ''),
(171, 5, 8, 102, '2026-05-21', 'V', ''),
(172, 5, 6, 62, '2026-05-17', 'X', ''),
(173, 5, 7, 62, '2026-05-19', 'V', ''),
(174, 5, 8, 62, '2026-05-21', 'V', ''),
(175, 5, 6, 64, '2026-05-17', 'V', ''),
(176, 5, 7, 64, '2026-05-19', 'V', ''),
(177, 5, 8, 64, '2026-05-21', 'V', ''),
(178, 5, 6, 24, '2026-05-17', 'V', ''),
(179, 5, 7, 24, '2026-05-19', 'V', ''),
(180, 5, 8, 24, '2026-05-21', 'V', ''),
(181, 5, 6, 104, '2026-05-17', 'M', ''),
(182, 5, 7, 104, '2026-05-19', 'V', ''),
(183, 5, 8, 104, '2026-05-21', 'V', ''),
(184, 5, 6, 105, '2026-05-17', 'V', ''),
(185, 5, 7, 105, '2026-05-19', 'V', ''),
(186, 5, 8, 105, '2026-05-21', 'M', ''),
(187, 5, 6, 65, '2026-05-17', 'V', ''),
(188, 5, 7, 65, '2026-05-19', 'V', ''),
(189, 5, 8, 65, '2026-05-21', 'V', ''),
(190, 5, 6, 25, '2026-05-17', 'V', ''),
(191, 5, 7, 25, '2026-05-19', 'V', ''),
(192, 5, 8, 25, '2026-05-21', 'V', ''),
(193, 5, 6, 61, '2026-05-17', 'V', ''),
(194, 5, 7, 61, '2026-05-19', 'V', ''),
(195, 5, 8, 61, '2026-05-21', 'V', ''),
(196, 5, 6, 21, '2026-05-17', 'V', ''),
(197, 5, 7, 21, '2026-05-19', 'V', ''),
(198, 5, 8, 21, '2026-05-21', 'V', ''),
(199, 5, 6, 101, '2026-05-17', 'V', ''),
(200, 5, 7, 101, '2026-05-19', 'V', ''),
(201, 5, 8, 101, '2026-05-21', 'V', ''),
(202, 5, 6, 103, '2026-05-17', 'V', ''),
(203, 5, 7, 103, '2026-05-19', 'V', ''),
(204, 5, 8, 103, '2026-05-21', 'V', ''),
(205, 5, 6, 23, '2026-05-17', 'V', ''),
(206, 5, 7, 23, '2026-05-19', 'V', ''),
(207, 5, 8, 23, '2026-05-21', 'V', ''),
(208, 5, 6, 63, '2026-05-17', 'V', ''),
(209, 5, 7, 63, '2026-05-19', 'V', ''),
(210, 5, 8, 63, '2026-05-21', 'V', ''),
(211, 4, 12, 57, '2026-06-01', 'V', ''),
(212, 4, 12, 17, '2026-06-01', 'V', ''),
(213, 4, 12, 97, '2026-06-01', 'V', ''),
(214, 4, 12, 56, '2026-06-01', 'V', ''),
(215, 4, 12, 20, '2026-06-01', 'V', ''),
(216, 4, 12, 96, '2026-06-01', 'V', ''),
(217, 4, 12, 60, '2026-06-01', 'V', ''),
(218, 4, 12, 100, '2026-06-01', 'V', ''),
(219, 4, 12, 16, '2026-06-01', 'V', ''),
(220, 4, 12, 99, '2026-06-01', 'V', ''),
(221, 4, 12, 19, '2026-06-01', 'V', ''),
(222, 4, 12, 59, '2026-06-01', 'V', ''),
(223, 4, 12, 98, '2026-06-01', 'V', ''),
(224, 4, 12, 58, '2026-06-01', 'V', ''),
(225, 4, 12, 18, '2026-06-01', 'V', ''),
(226, 3, 4, 94, '2026-05-04', 'V', ''),
(227, 3, 5, 94, '2026-05-06', 'V', ''),
(228, 3, 4, 54, '2026-05-04', 'V', ''),
(229, 3, 5, 54, '2026-05-06', 'V', ''),
(230, 3, 4, 15, '2026-05-04', 'V', ''),
(231, 3, 5, 15, '2026-05-06', 'V', ''),
(232, 3, 4, 93, '2026-05-04', 'V', ''),
(233, 3, 5, 93, '2026-05-06', 'V', ''),
(234, 3, 4, 53, '2026-05-04', 'V', ''),
(235, 3, 5, 53, '2026-05-06', 'V', ''),
(236, 3, 4, 12, '2026-05-04', 'V', ''),
(237, 3, 5, 12, '2026-05-06', 'V', ''),
(238, 3, 4, 91, '2026-05-04', 'V', ''),
(239, 3, 5, 91, '2026-05-06', 'M', ''),
(240, 3, 4, 11, '2026-05-04', 'X', ''),
(241, 3, 5, 51, '2026-05-06', 'V', ''),
(242, 3, 4, 92, '2026-05-04', 'V', ''),
(243, 3, 5, 92, '2026-05-06', 'V', ''),
(244, 3, 4, 13, '2026-05-04', 'V', ''),
(245, 3, 5, 13, '2026-05-06', 'M', ''),
(246, 3, 4, 52, '2026-05-04', 'M', ''),
(247, 3, 5, 52, '2026-05-06', 'X', ''),
(248, 3, 4, 55, '2026-05-04', 'V', ''),
(249, 3, 5, 55, '2026-05-06', 'V', ''),
(250, 3, 4, 14, '2026-05-04', 'V', ''),
(251, 3, 5, 14, '2026-05-06', 'V', ''),
(252, 3, 4, 95, '2026-05-04', 'V', ''),
(253, 3, 5, 95, '2026-05-06', 'V', ''),
(254, 2, 2, 88, '2026-05-10', 'V', ''),
(255, 2, 18, 88, '2026-06-09', 'V', ''),
(256, 2, 2, 48, '2026-05-10', 'V', ''),
(257, 2, 2, 9, '2026-05-10', 'V', ''),
(258, 2, 2, 86, '2026-05-10', 'V', ''),
(259, 2, 2, 46, '2026-05-10', 'V', ''),
(260, 2, 2, 10, '2026-05-10', 'V', ''),
(261, 2, 2, 49, '2026-05-10', 'V', ''),
(262, 2, 2, 8, '2026-05-10', 'V', ''),
(263, 2, 2, 50, '2026-05-10', 'V', ''),
(264, 2, 2, 6, '2026-05-10', 'V', ''),
(265, 2, 2, 89, '2026-05-10', 'V', ''),
(266, 2, 2, 90, '2026-05-10', 'V', ''),
(267, 2, 2, 87, '2026-05-10', 'V', ''),
(268, 2, 2, 47, '2026-05-10', 'V', ''),
(272, 9, 188, 130, '2026-06-11', 'V', ''),
(304, 3, 56, 11, '2026-06-08', 'V', ''),
(305, 3, 56, 12, '2026-06-08', 'V', ''),
(306, 3, 56, 13, '2026-06-08', 'V', ''),
(307, 3, 56, 14, '2026-06-08', 'V', ''),
(308, 3, 56, 15, '2026-06-08', 'V', ''),
(309, 3, 56, 51, '2026-06-08', 'V', ''),
(310, 3, 56, 52, '2026-06-08', 'V', ''),
(311, 3, 56, 53, '2026-06-08', 'V', ''),
(312, 3, 56, 54, '2026-06-08', 'V', ''),
(313, 3, 56, 55, '2026-06-08', 'V', ''),
(314, 3, 56, 91, '2026-06-08', 'V', ''),
(315, 3, 56, 92, '2026-06-08', 'V', ''),
(316, 3, 56, 93, '2026-06-08', 'V', ''),
(317, 3, 56, 94, '2026-06-08', 'V', ''),
(318, 3, 56, 95, '2026-06-08', 'V', '');

-- --------------------------------------------------------

--
-- Table structure for table `hocphi`
--

CREATE TABLE `hocphi` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) DEFAULT 1 COMMENT '1: Hoạt động, 0: Khóa/Ẩn'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hocphi`
--

INSERT INTO `hocphi` (`id`, `name`, `status`) VALUES
(1, 'Chưa đóng', 1),
(2, 'Đóng 1 phần', 1),
(3, 'Đã đóng', 1);

-- --------------------------------------------------------

--
-- Table structure for table `hocvien`
--

CREATE TABLE `hocvien` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `sdt` varchar(20) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `diachi` text DEFAULT NULL,
  `ngaysinh` datetime DEFAULT NULL,
  `loaihocvien_id` int(11) DEFAULT NULL,
  `hocphi_id` int(20) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Đang học',
  `avatar` varchar(255) DEFAULT 'default-avatar.png',
  `is_first_login` tinyint(1) DEFAULT 1,
  `reset_otp` varchar(6) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hocvien`
--

INSERT INTO `hocvien` (`id`, `name`, `sdt`, `email`, `password`, `diachi`, `ngaysinh`, `loaihocvien_id`, `hocphi_id`, `status`, `avatar`, `is_first_login`, `reset_otp`, `reset_expires`) VALUES
(1, 'Nguyễn Văn A', '0345617226', NULL, '123', 'a', '2005-05-15 00:00:00', 1, 3, 'Đã tốt nghiệp', 'hv_1781203245_9279.png', 1, NULL, NULL),
(2, 'Trần Thị B', '0987654321', NULL, NULL, 'Hải Phòng', '2006-10-20 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(3, 'Lê Văn Cường', '0901112233', NULL, NULL, 'Đà Nẵng', '2004-02-28 00:00:00', 3, 3, 'Bảo lưu', 'default-avatar.png', 1, NULL, NULL),
(5, 'Văn B', '0461592564', NULL, '123', 'Cát Bà', '2026-05-20 00:00:00', 2, 2, 'Đang học', 'hv_1781203149_1457.png', 1, NULL, NULL),
(6, 'Nguyễn Quý Hoàng Hải ', '0345879126', NULL, '123', 'Vĩnh Hòa', '2012-12-24 00:00:00', 3, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(8, 'Nguyễn Hoàng Anh', '0348294976', 'anh93868@st.vimaru.edu.vn', '$2y$10$.rB3JU7Zmm3/REAHXHroEO8icbA/qT3svrD/xH1iJjUtG7d257Hbi', 'An Lão', '2026-05-30 00:00:00', 2, 3, 'Đang học', 'hv_6a2b0261d1e3e7.37197346.png', 0, NULL, NULL),
(9, 'HA', '123', NULL, '123456', 'An Lão', '2026-06-01 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 0, NULL, NULL),
(10, 'Lê Khắc Duy', '0912345601', NULL, '123', 'Hà Nội', '2005-02-12 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(11, 'Phạm Minh Tuấn', '0912345602', NULL, '123', 'Hải Phòng', '2004-06-18 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(12, 'Nguyễn Hoàng Yến', '0912345603', NULL, '123', 'Bắc Ninh', '2006-09-25 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(13, 'Trần Đức Anh', '0912345604', NULL, '123', 'Nam Định', '2005-11-05 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(14, 'Vũ Thị Thúy', '0912345605', NULL, '123', 'Hưng Yên', '2006-01-14 00:00:00', 1, 1, 'Bảo lưu', 'default-avatar.png', 1, NULL, NULL),
(15, 'Hoàng Văn Nam', '0912345606', NULL, '123', 'Hà Nội', '2004-08-22 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(16, 'Đỗ Thúy Quỳnh', '0912345607', NULL, '123', 'Thái Bình', '2005-04-30 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(17, 'Bùi Tiến Dũng', '0912345608', NULL, '123', 'Thanh Hóa', '2003-12-11 00:00:00', 1, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(18, 'Phan Thị Ngọc', '0912345609', NULL, '123', 'Nghệ An', '2006-07-07 00:00:00', 2, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(19, 'Ngô Quốc Khánh', '0912345610', NULL, '123', 'Quảng Ninh', '2005-03-19 00:00:00', 1, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(20, 'Đặng Trung Kiên', '0912345611', NULL, '123', 'Hà Nội', '2004-10-02 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(21, 'Lý Thu Thảo', '0912345612', NULL, '123', 'Vĩnh Phúc', '2006-05-16 00:00:00', 1, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(22, 'Dương Đình Trọng', '0912345613', NULL, '123', 'Bắc Giang', '2005-08-29 00:00:00', 3, 1, 'Bảo lưu', 'default-avatar.png', 1, NULL, NULL),
(23, 'Mai Phương Thảo', '0912345614', NULL, '123', 'Hải Dương', '2006-12-03 00:00:00', 1, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(24, 'Đinh Quang Huy', '0912345615', NULL, '123', 'Ninh Bình', '2004-02-20 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(25, 'Hà Thị Thanh', '0912345616', NULL, '123', 'Phú Thọ', '2007-01-25 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(26, 'Trịnh Lê Hùng', '0912345617', NULL, '123', 'Hà Nội', '2005-06-12 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(27, 'Vũ Đăng Khoa', '0912345618', NULL, '123', 'Thái Nguyên', '2003-09-09 00:00:00', 1, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(28, 'Đoàn Minh Tuyết', '0912345619', NULL, '123', 'Quảng Ninh', '2006-10-15 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(29, 'Tạ Văn Cường', '0912345620', NULL, '123', 'Hà Nam', '2005-07-21 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(30, 'Phùng Bảo Châu', '0912345621', NULL, '123', 'Hà Nội', '2006-03-31 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(31, 'Lương Tiến Đạt', '0912345622', NULL, '123', 'Lạng Sơn', '2004-11-14 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(32, 'Giáp Thị Linh', '0912345623', NULL, '123', 'Bắc Giang', '2005-05-02 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(33, 'Trần Bảo Nam', '0912345624', NULL, '123', 'Hải Phòng', '2007-04-17 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(34, 'Nguyễn Bích Thủy', '0912345625', NULL, '123', 'Hà Nội', '2005-01-20 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(35, 'Phạm Gia Khánh', '0912345626', NULL, '123', 'Đà Nẵng', '2004-05-28 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(36, 'Lê Thị Diễm', '0912345627', NULL, '123', 'Quảng Nam', '2006-08-11 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(37, 'Vũ Hoàng Long', '0912345628', NULL, '123', 'Đồng Nai', '2005-12-24 00:00:00', 1, 1, 'Bảo lưu', 'default-avatar.png', 1, NULL, NULL),
(38, 'Hoàng Minh Quân', '0912345629', NULL, '123', 'TP.HCM', '2004-03-05 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(39, 'Đỗ Ngọc Ánh', '0912345630', NULL, '123', 'Bình Dương', '2006-02-18 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(40, 'Nguyễn Văn Trọng', '0912345631', NULL, '123', 'Cần Thơ', '2005-09-13 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(41, 'Trần Diệu Huyền', '0912345632', NULL, '123', 'Vũng Tàu', '2005-04-08 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(42, 'Bùi Minh Triết', '0912345633', NULL, '123', 'An Giang', '2003-07-22 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(43, 'Phan Thúy Vi', '0912345634', NULL, '123', 'Kiên Giang', '2006-11-30 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(44, 'Ngô Tiến Sỹ', '0912345635', NULL, '123', 'Long An', '2005-10-10 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(45, 'Đặng Hồng Nhung', '0912345636', NULL, '123', 'Tiền Giang', '2004-12-05 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(46, 'Lâm Vĩnh Khang', '0912345637', NULL, '123', 'Sóc Trăng', '2006-06-14 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(47, 'Vương Mỹ Linh', '0912345638', NULL, '123', 'Trà Vinh', '2005-03-27 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(48, 'Cao Xuân Trường', '0912345639', NULL, '123', 'Bến Tre', '2004-09-19 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(49, 'Nguyễn Hải Yến', '0912345640', NULL, '123', 'Cà Mau', '2007-02-08 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(50, 'Nguyễn Minh Triết', '0912345641', NULL, '123', 'Hà Nội', '2005-04-11 00:00:00', 1, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(51, 'Phạm Thu Phương', '0912345642', NULL, '123', 'Hải Phòng', '2004-08-19 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(52, 'Trần Hoàng Bách', '0912345643', NULL, '123', 'Quảng Ninh', '2006-01-22 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(53, 'Lê Thùy Dương', '0912345644', NULL, '123', 'Nam Định', '2005-09-05 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(54, 'Hoàng Hải Đăng', '0912345645', NULL, '123', 'Hưng Yên', '2006-03-14 00:00:00', 1, 1, 'Bảo lưu', 'default-avatar.png', 1, NULL, NULL),
(55, 'Vũ Quốc Bảo', '0912345646', NULL, '123', 'Hà Nội', '2004-07-27 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(56, 'Đặng Kim Ngân', '0912345647', NULL, '123', 'Thái Bình', '2005-05-12 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(57, 'Bùi Gia Huy', '0912345648', NULL, '123', 'Thanh Hóa', '2003-11-18 00:00:00', 1, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(58, 'Phan Hoài Nam', '0912345649', NULL, '123', 'Nghệ An', '2006-06-09 00:00:00', 2, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(59, 'Ngô Thanh Hằng', '0912345650', NULL, '123', 'Bắc Ninh', '2005-02-28 00:00:00', 1, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(60, 'Đỗ Anh Tuấn', '0912345651', NULL, '123', 'Hà Nội', '2004-12-02 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(61, 'Lý Phương Trinh', '0912345652', NULL, '123', 'Vĩnh Phúc', '2006-04-13 00:00:00', 1, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(62, 'Dương Thế Vinh', '0912345653', NULL, '123', 'Bắc Giang', '2005-07-19 00:00:00', 3, 1, 'Bảo lưu', 'default-avatar.png', 1, NULL, NULL),
(63, 'Mai Quỳnh Chi', '0912345654', NULL, '123', 'Hải Dương', '2006-10-03 00:00:00', 1, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(64, 'Đinh Nhật Minh', '0912345655', NULL, '123', 'Ninh Bình', '2004-01-29 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(65, 'Hà Ngọc Huyền', '0912345656', NULL, '123', 'Phú Thọ', '2007-03-22 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(66, 'Trịnh Minh Khôi', '0912345657', NULL, '123', 'Hà Nội', '2005-08-11 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(67, 'Vũ Thùy Linh', '0912345658', NULL, '123', 'Thái Nguyên', '2003-05-05 00:00:00', 1, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(68, 'Đoàn Văn Thái', '0912345659', NULL, '123', 'Quảng Ninh', '2006-09-17 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(69, 'Tạ Tú Anh', '0912345660', NULL, '123', 'Hà Nam', '2005-06-25 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(70, 'Phùng Đức Thịnh', '0912345661', NULL, '123', 'Hà Nội', '2006-02-20 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(71, 'Lương Khánh An', '0912345662', NULL, '123', 'Lạng Sơn', '2004-10-15 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(72, 'Giáp Trung Kiên', '0912345663', NULL, '123', 'Bắc Giang', '2005-04-09 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(73, 'Trần Khánh Huyền', '0912345664', NULL, '123', 'Hải Phòng', '2007-05-14 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(74, 'Nguyễn Hữu Đạt', '0912345665', NULL, '123', 'Hà Nội', '2005-02-26 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(75, 'Phạm Minh Khuê', '0912345666', NULL, '123', 'Đà Nẵng', '2004-06-21 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(76, 'Lê Văn Thắng', '0912345667', NULL, '123', 'Quảng Nam', '2006-07-15 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(77, 'Vũ Trà My', '0912345668', NULL, '123', 'Đồng Nai', '2005-11-20 00:00:00', 1, 1, 'Bảo lưu', 'default-avatar.png', 1, NULL, NULL),
(78, 'Hoàng Đức Thắng', '0912345669', NULL, '123', 'TP.HCM', '2004-02-09 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(79, 'Đỗ Thúy Vy', '0912345670', NULL, '123', 'Bình Dương', '2006-01-11 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(80, 'Nguyễn Thành Long', '0912345671', NULL, '123', 'Cần Thơ', '2005-08-23 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(81, 'Trần Phương Uyên', '0912345672', NULL, '123', 'Vũng Tàu', '2005-03-12 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(82, 'Bùi Văn Hùng', '0912345673', NULL, '123', 'An Giang', '2003-08-16 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(83, 'Phan Mai Chi', '0912345674', NULL, '123', 'Kiên Giang', '2006-10-25 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(84, 'Ngô Đình Quang', '0912345675', NULL, '123', 'Long An', '2005-09-02 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(85, 'Đặng Ánh Tuyết', '0912345676', NULL, '123', 'Tiền Giang', '2004-11-14 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(86, 'Lâm Tuấn Kiệt', '0912345677', NULL, '123', 'Sóc Trăng', '2006-05-18 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(87, 'Vương Diễm My', '0912345678', NULL, '123', 'Trà Vinh', '2005-02-22 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(88, 'Cao Minh Nhật', '0912345679', NULL, '123', 'Bến Tre', '2004-07-11 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(89, 'Nguyễn Thục Quyên', '0912345680', NULL, '123', 'Cà Mau', '2007-01-15 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(90, 'Phạm Nhật Huy', '0912345681', NULL, '123', 'Hà Nội', '2005-05-14 00:00:00', 1, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(91, 'Nguyễn Khánh Linh', '0912345682', NULL, '123', 'Hải Phòng', '2004-09-12 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(92, 'Trần Đăng Khoa', '0912345683', NULL, '123', 'Quảng Ninh', '2006-02-15 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(93, 'Lê Minh Hằng', '0912345684', NULL, '123', 'Nam Định', '2005-10-08 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(94, 'Hoàng Gia Bảo', '0912345685', NULL, '123', 'Hưng Yên', '2006-04-20 00:00:00', 1, 1, 'Bảo lưu', 'default-avatar.png', 1, NULL, NULL),
(95, 'Vũ Thục Anh', '0912345686', NULL, '123', 'Hà Nội', '2004-08-11 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(96, 'Đặng Tuấn Tú', '0912345687', NULL, '123', 'Thái Bình', '2005-06-22 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(97, 'Bùi Tuyết Mai', '0912345688', NULL, '123', 'Thanh Hóa', '2003-12-25 00:00:00', 1, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(98, 'Phan Đức Thắng', '0912345689', NULL, '123', 'Nghệ An', '2006-07-14 00:00:00', 2, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(99, 'Ngô Bảo Ngọc', '0912345690', NULL, '123', 'Bắc Ninh', '2005-03-19 00:00:00', 1, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(100, 'Đỗ Hoàng Long', '0912345691', NULL, '123', 'Hà Nội', '2004-11-28 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(101, 'Lý Thu Trang', '0912345692', NULL, '123', 'Vĩnh Phúc', '2006-05-02 00:00:00', 1, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(102, 'Dương Minh Quân', '0912345693', NULL, '123', 'Bắc Giang', '2005-08-12 00:00:00', 3, 1, 'Bảo lưu', 'default-avatar.png', 1, NULL, NULL),
(103, 'Mai Ánh Dương', '0912345694', NULL, '123', 'Hải Dương', '2006-11-15 00:00:00', 1, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(104, 'Đinh Tiến Dũng', '0912345695', NULL, '123', 'Ninh Bình', '2004-02-14 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(105, 'Hà Mỹ Duyên', '0912345696', NULL, '123', 'Phú Thọ', '2007-04-29 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(106, 'Trịnh Quốc Việt', '0912345697', NULL, '123', 'Hà Nội', '2005-09-01 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(107, 'Vũ Phương Thảo', '0912345698', NULL, '123', 'Thái Nguyên', '2003-06-18 00:00:00', 1, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(108, 'Đoàn Bảo Lâm', '0912345699', NULL, '123', 'Quảng Ninh', '2006-10-22 00:00:00', 2, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(109, 'Tạ Thị Hoa', '0912345700', NULL, '123', 'Hà Nam', '2005-07-09 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(110, 'Phùng Tấn Phát', '0912345701', NULL, '123', 'Hà Nội', '2006-03-12 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(111, 'Lương Thúy Hiền', '0912345702', NULL, '123', 'Lạng Sơn', '2004-11-20 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(112, 'Giáp Văn Nam', '0912345703', NULL, '123', 'Bắc Giang', '2005-05-18 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(113, 'Trần Diệu Nhi', '0912345704', NULL, '123', 'Hải Phòng', '2007-06-02 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(114, 'Nguyễn Đức Toàn', '0912345705', NULL, '123', 'Hà Nội', '2005-03-04 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(115, 'Phạm Thanh Trúc', '0912345706', NULL, '123', 'Đà Nẵng', '2004-07-15 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(116, 'Lê Đình Phong', '0912345707', NULL, '123', 'Quảng Nam', '2006-08-27 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(117, 'Vũ Khánh Linh', '0912345708', NULL, '123', 'Đồng Nai', '2005-12-10 00:00:00', 1, 1, 'Bảo lưu', 'default-avatar.png', 1, NULL, NULL),
(118, 'Hoàng Chí Kiên', '0912345709', NULL, '123', 'TP.HCM', '2004-03-16 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(119, 'Đỗ Quỳnh Hương', '0912345710', NULL, '123', 'Bình Dương', '2006-02-04 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(120, 'Nguyễn Trọng Nghĩa', '0912345711', NULL, '123', 'Cần Thơ', '2005-09-29 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(121, 'Trần Hoài An', '0912345712', NULL, '123', 'Vũng Tàu', '2005-04-21 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(122, 'Bùi Ngọc Phát', '0912345713', NULL, '123', 'An Giang', '2003-09-02 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(123, 'Phan Cẩm Ly', '0912345714', NULL, '123', 'Kiên Giang', '2006-11-12 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(124, 'Ngô Xuân Phước', '0912345715', NULL, '123', 'Long An', '2005-10-24 00:00:00', 2, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(125, 'Đặng Tuyết Mai', '0912345716', NULL, '123', 'Tiền Giang', '2004-12-19 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(126, 'Lâm Gia Huy', '0912345717', NULL, '123', 'Sóc Trăng', '2006-06-08 00:00:00', 3, 3, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(127, 'Vương Thúy Diễm', '0912345718', NULL, '123', 'Trà Vinh', '2005-03-14 00:00:00', 1, 2, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(128, 'Cao Anh Tuấn', '0912345719', NULL, '123', 'Bến Tre', '2004-08-05 00:00:00', 2, 3, 'Đã tốt nghiệp', 'default-avatar.png', 1, NULL, NULL),
(129, 'Nguyễn Hồng Hạnh', '0912345720', NULL, '123', 'Cà Mau', '2007-02-23 00:00:00', 1, 1, 'Đang học', 'default-avatar.png', 1, NULL, NULL),
(130, 'Người Test', '0348294978', NULL, '123456', 's', '2007-05-11 00:00:00', 2, 3, 'Đang học', 'uploads/avatar/student_130_1781204188.png', 0, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ket_qua`
--

CREATE TABLE `ket_qua` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `dethi_id` int(11) NOT NULL,
  `diem` decimal(3,1) DEFAULT 0.0,
  `nhan_xet` text DEFAULT NULL,
  `ai_cham` text DEFAULT NULL,
  `so_cau_dung` int(11) DEFAULT 0,
  `tong_so_cau` int(11) DEFAULT 0,
  `ngay_lam` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ket_qua`
--

INSERT INTO `ket_qua` (`id`, `student_id`, `dethi_id`, `diem`, `nhan_xet`, `ai_cham`, `so_cau_dung`, `tong_so_cau`, `ngay_lam`) VALUES
(41, 9, 47, 6.0, NULL, NULL, 3, 5, '2026-06-01 19:29:58'),
(42, 9, 47, 7.5, '10/10', NULL, 3, 4, '2026-06-01 19:32:11'),
(43, 9, 50, 0.0, 'Task Response (6.0): Bài trả lời đúng đề, nêu được cả ưu và nhược điểm của làm việc tại nhà.\r\nÝ tưởng rõ ràng nhưng còn đơn giản, chưa phát triển sâu.\r\nCoherence & Cohesion (6.0): Bố cục tốt, có mở bài, thân bài, kết luận rõ ràng.\r\nDùng từ nối khá hợp lý như First, Moreover, In conclusion.\r\nLexical Resource (5.5): Từ vựng phù hợp chủ đề nhưng còn lặp và khá cơ bản.\r\nCó một số lỗi dùng từ và thiếu mạo từ (have car → have a car).\r\nGrammar Range & Accuracy (5.0): Có nhiều lỗi ngữ pháp nhỏ.\r\nLỗi phổ biến: chia động từ và số ít/số nhiều (it make → it makes).\r\nCâu chủ yếu là câu đơn, chưa có nhiều cấu trúc phức tạp.\r\nOverall estimated band: 5.5 – Bài dễ hiểu nhưng cần cải thiện ngữ pháp và phát triển ý sâu hơn.', NULL, 0, 0, '2026-06-01 19:40:57'),
(44, 9, 50, 0.0, 'Task Response (6.0): Bài trả lời đúng đề, nêu được cả ưu và nhược điểm của làm việc tại nhà.\r\nÝ tưởng rõ ràng nhưng còn đơn giản, chưa phát triển sâu.\r\nCoherence & Cohesion (6.0): Bố cục tốt, có mở bài, thân bài, kết luận rõ ràng.\r\nDùng từ nối khá hợp lý như First, Moreover, In conclusion.\r\nLexical Resource (5.5): Từ vựng phù hợp chủ đề nhưng còn lặp và khá cơ bản.\r\nCó một số lỗi dùng từ và thiếu mạo từ (have car → have a car).\r\nGrammar Range & Accuracy (5.0): Có nhiều lỗi ngữ pháp nhỏ.\r\nLỗi phổ biến: chia động từ và số ít/số nhiều (it make → it makes).\r\nCâu chủ yếu là câu đơn, chưa có nhiều cấu trúc phức tạp.\r\nOverall estimated band: 5.5 – Bài dễ hiểu nhưng cần cải thiện ngữ pháp và phát triển ý sâu hơn.', NULL, 0, 0, '2026-06-01 19:41:23'),
(45, 9, 50, 0.0, 'Task Response (6.0): Bài trả lời đúng đề, nêu được cả ưu và nhược điểm của làm việc tại nhà.\r\nÝ tưởng rõ ràng nhưng còn đơn giản, chưa phát triển sâu.\r\nCoherence & Cohesion (6.0): Bố cục tốt, có mở bài, thân bài, kết luận rõ ràng.\r\nDùng từ nối khá hợp lý như First, Moreover, In conclusion.\r\nLexical Resource (5.5): Từ vựng phù hợp chủ đề nhưng còn lặp và khá cơ bản.\r\nCó một số lỗi dùng từ và thiếu mạo từ (have car → have a car).\r\nGrammar Range & Accuracy (5.0): Có nhiều lỗi ngữ pháp nhỏ.\r\nLỗi phổ biến: chia động từ và số ít/số nhiều (it make → it makes).\r\nCâu chủ yếu là câu đơn, chưa có nhiều cấu trúc phức tạp.\r\nOverall estimated band: 5.5 – Bài dễ hiểu nhưng cần cải thiện ngữ pháp và phát triển ý sâu hơn.', '<strong>Đánh giá bài viết</strong><br />\r\n<br />\r\n<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu chí 1: Task Achievement/Response (TA/TR)</h6><br />\r\n<li>Bài viết đã đạt được yêu cầu cơ bản của đề bài, đó là thảo luận về lợi ích và hạn chế của việc làm việc từ xa tại nhà.</li><br />\r\n<li>Tuy nhiên, bài viết chưa thể hiện sự sâu sắc và chi tiết trong việc thảo luận về các vấn đề này.</li><br />\r\n<li>Một số ý tưởng được trình bày một cách đơn giản và chưa được phát triển đầy đủ.</li><br />\r\n<li><strong>Điểm số:</strong> 5.5/9</li><br />\r\n<br />\r\n<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu chí 2: Coherence and Cohesion (CC)</h6><br />\r\n<li>Bài viết có cấu trúc rõ ràng và dễ theo dõi, với từng đoạn văn được sắp xếp logic.</li><br />\r\n<li>Tuy nhiên, việc liên kết giữa các đoạn văn chưa được thực hiện một cách mượt mà.</li><br />\r\n<li>Một số câu văn có thể được kết nối tốt hơn để tăng cường sự mạch lạc của bài viết.</li><br />\r\n<li><strong>Điểm số:</strong> 5.0/9</li><br />\r\n<br />\r\n<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu chí 3: Lexical Resource (LR)</h6><br />\r\n<li>Bài viết sử dụng từ vựng cơ bản và chưa có nhiều từ vựng phức tạp.</li><br />\r\n<li>Một số từ vựng được sử dụng không chính xác hoặc không phù hợp với ngữ cảnh.</li><br />\r\n<li>Ví dụ: <strong>&quot;This way has allowed them to do their duties from their homes&quot;</strong> có thể được thay thế bằng <strong>&quot;This method has enabled them to perform their tasks from home&quot;</strong>.</li><br />\r\n<li><strong>Điểm số:</strong> 4.5/9</li><br />\r\n<br />\r\n<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu chí 4: Grammatical Range and Accuracy (GRA)</h6><br />\r\n<li>Bài viết có một số lỗi ngữ pháp, chẳng hạn như:</li><br />\r\n + <strong>&quot;information technology allow&quot;</strong> nên là <strong>&quot;information technology allows&quot;</strong>.<br />\r\n + <strong>&quot;People will not be late to work&quot;</strong> nên là <strong>&quot;People will not be late for work&quot;</strong>.<br />\r\n + <strong>&quot;Add to this, it make them feel less stressful&quot;</strong> nên là <strong>&quot;Additionally, it makes them feel less stressed&quot;</strong>.<br />\r\n<li><strong>Điểm số:</strong> 4.0/9</li><br />\r\n<br />\r\n<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Điểm số tổng thể</h6><br />\r\n<li><strong>Điểm số:</strong> 4.75/9</li><br />\r\n<br />\r\n<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Nhận xét và đề xuất</h6><br />\r\n<li>Bài viết cần được cải thiện về mặt từ vựng và ngữ pháp.</li><br />\r\n<li>Cần phát triển ý tưởng một cách sâu sắc và chi tiết hơn.</li><br />\r\n<li>Cần tăng cường sự mạch lạc và liên kết giữa các đoạn văn.</li><br />\r\n<li>Cần kiểm tra lại lỗi ngữ pháp và từ vựng trước khi nộp bài.</li>', 0, 0, '2026-06-01 19:41:27'),
(46, 9, 35, 0.0, NULL, NULL, 0, 0, '2026-06-05 17:38:31'),
(47, 9, 26, 0.0, NULL, NULL, 0, 0, '2026-06-05 17:38:46'),
(48, 8, 64, 0.0, NULL, NULL, 0, 4, '2026-06-08 13:47:37'),
(49, 8, 64, 0.0, NULL, NULL, 0, 27, '2026-06-08 14:28:08'),
(50, 8, 65, 0.0, NULL, NULL, 0, 19, '2026-06-08 14:33:50'),
(51, 8, 66, 0.0, NULL, NULL, 0, 0, '2026-06-08 14:43:45'),
(52, 8, 66, 0.0, NULL, NULL, 0, 0, '2026-06-08 14:44:18'),
(53, 8, 66, 0.0, ' Đánh Giá Bài Viết\r\n\r\n\r\n#\r\n Tiêu Chí 1: Task Achievement/Response (TA/TR)\r\n\r\n\r\nBài viết đã đạt được yêu cầu của đề bài, mô tả và so sánh dữ liệu về mức độ ô nhiễm không khí ở bốn thành phố trong năm 2000.\r\n\r\n\r\nĐối với câu 2, bài viết đã thể hiện quan điểm cá nhân về việc các trường đại học cung cấp khóa học trực tuyến thay vì lớp học truyền thống trên khuôn viên trường.\r\n\r\n\r\nTuy nhiên, một số ý tưởng chưa được phát triển đầy đủ, và bài viết có thể được cải thiện với việc cung cấp thêm ví dụ và chi tiết cụ thể.\r\n\r\n\r\nĐiểm: 6.5/9\r\n\r\n\r\n#\r\n Tiêu Chí 2: Coherence and Cohesion (CC)\r\n\r\n\r\nBài viết có một cấu trúc rõ ràng và logic, với mỗi đoạn văn có một chủ đề chính.\r\n\r\n\r\nSử dụng từ nối và các từ chuyển tiếp như \"In detail\", \"On the other hand\", \"First of all\", \"Another advantage\" giúp kết nối các ý tưởng.\r\n\r\n\r\nTuy nhiên, có một số đoạn chuyển tiếp giữa các ý tưởng chưa được mượt mà, và việc sử dụng từ nối có thể được đa dạng hóa hơn.\r\n\r\n\r\nĐiểm: 6.0/9\r\n\r\n\r\n#\r\n Tiêu Chí 3: Lexical Resource (LR)\r\n\r\n\r\nBài viết sử dụng một lượng từ vựng đủ để thể hiện ý tưởng, bao gồm cả từ ngữ liên quan đến chủ đề như \"air pollutants\", \"online courses\", \"flexibility\".\r\n\r\n\r\nTuy nhiên, từ vựng chưa được đa dạng hóa, và có một số từ ngữ được lặp lại nhiều lần.\r\n\r\n\r\nViệc sử dụng từ đồng nghĩa và các cụm từ phức tạp có thể được cải thiện để tăng độ phong phú cho bài viết.\r\n\r\n\r\nĐiểm: 5.5/9\r\n\r\n\r\n#\r\n Tiêu Chí 4: Grammatical Range and Accuracy (GRA)\r\n\r\n\r\nBài viết thể hiện sự kiểm soát tốt về cấu trúc câu, bao gồm cả câu đơn giản và phức tạp.\r\n\r\n\r\nTuy nhiên, vẫn có một số lỗi về ngữ pháp, chẳng hạn như sử dụng thì verb chưa chính xác và thiếu sự đồng nhất về chủ ngữ.\r\n\r\n\r\nĐể cải thiện, cần chú ý đến việc kiểm tra và chỉnh sửa các lỗi ngữ pháp.\r\n\r\n\r\nĐiểm: 5.5/9\r\n\r\n\r\n\r\n Điểm Tổng\r\n\r\n\r\nĐiểm trung bình: 6.0/9\r\n\r\n\r\nBài viết này đạt được điểm trung bình, thể hiện khả năng viết và trình bày ý tưởng một cách rõ ràng. Tuy nhiên, để đạt được điểm cao hơn, cần cải thiện về mặt từ vựng, đa dạng hóa câu và chú ý đến các lỗi ngữ pháp.', '<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Đánh Giá Bài Viết</h6><br />\r\n<br />\r\n#<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu Chí 1: Task Achievement/Response (TA/TR)</h6><br />\r\n<li>Bài viết đã đạt được yêu cầu của đề bài, mô tả và so sánh dữ liệu về mức độ ô nhiễm không khí ở bốn thành phố trong năm 2000.</li><br />\r\n<li>Đối với câu 2, bài viết đã thể hiện quan điểm cá nhân về việc các trường đại học cung cấp khóa học trực tuyến thay vì lớp học truyền thống trên khuôn viên trường.</li><br />\r\n<li>Tuy nhiên, một số ý tưởng chưa được phát triển đầy đủ, và bài viết có thể được cải thiện với việc cung cấp thêm ví dụ và chi tiết cụ thể.</li><br />\r\n<li><strong>Điểm:</strong> 6.5/9</li><br />\r\n<br />\r\n#<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu Chí 2: Coherence and Cohesion (CC)</h6><br />\r\n<li>Bài viết có một cấu trúc rõ ràng và logic, với mỗi đoạn văn có một chủ đề chính.</li><br />\r\n<li>Sử dụng từ nối và các từ chuyển tiếp như &quot;In detail&quot;, &quot;On the other hand&quot;, &quot;First of all&quot;, &quot;Another advantage&quot; giúp kết nối các ý tưởng.</li><br />\r\n<li>Tuy nhiên, có một số đoạn chuyển tiếp giữa các ý tưởng chưa được mượt mà, và việc sử dụng từ nối có thể được đa dạng hóa hơn.</li><br />\r\n<li><strong>Điểm:</strong> 6.0/9</li><br />\r\n<br />\r\n#<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu Chí 3: Lexical Resource (LR)</h6><br />\r\n<li>Bài viết sử dụng một lượng từ vựng đủ để thể hiện ý tưởng, bao gồm cả từ ngữ liên quan đến chủ đề như &quot;air pollutants&quot;, &quot;online courses&quot;, &quot;flexibility&quot;.</li><br />\r\n<li>Tuy nhiên, từ vựng chưa được đa dạng hóa, và có một số từ ngữ được lặp lại nhiều lần.</li><br />\r\n<li>Việc sử dụng từ đồng nghĩa và các cụm từ phức tạp có thể được cải thiện để tăng độ phong phú cho bài viết.</li><br />\r\n<li><strong>Điểm:</strong> 5.5/9</li><br />\r\n<br />\r\n#<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu Chí 4: Grammatical Range and Accuracy (GRA)</h6><br />\r\n<li>Bài viết thể hiện sự kiểm soát tốt về cấu trúc câu, bao gồm cả câu đơn giản và phức tạp.</li><br />\r\n<li>Tuy nhiên, vẫn có một số lỗi về ngữ pháp, chẳng hạn như <strong>sử dụng thì verb chưa chính xác</strong> và <strong>thiếu sự đồng nhất về chủ ngữ</strong>.</li><br />\r\n<li>Để cải thiện, cần chú ý đến việc kiểm tra và chỉnh sửa các lỗi ngữ pháp.</li><br />\r\n<li><strong>Điểm:</strong> 5.5/9</li><br />\r\n<br />\r\n<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Điểm Tổng</h6><br />\r\n<li><strong>Điểm trung bình:</strong> 6.0/9</li><br />\r\n<li>Bài viết này đạt được điểm trung bình, thể hiện khả năng viết và trình bày ý tưởng một cách rõ ràng. Tuy nhiên, để đạt được điểm cao hơn, cần cải thiện về mặt từ vựng, đa dạng hóa câu và chú ý đến các lỗi ngữ pháp.</li>', 0, 0, '2026-06-08 14:44:23'),
(54, 8, 66, 0.0, ' Đánh Giá Bài Viết\r\n\r\n\r\n#\r\n Tiêu Chí 1: Task Achievement/Response (TA/TR)\r\n\r\n\r\nBài viết đã đạt được yêu cầu của đề bài, mô tả và so sánh dữ liệu về mức độ ô nhiễm không khí ở bốn thành phố trong năm 2000.\r\n\r\n\r\nĐối với câu 2, bài viết đã thể hiện quan điểm cá nhân về việc các trường đại học cung cấp khóa học trực tuyến thay vì lớp học truyền thống trên khuôn viên trường.\r\n\r\n\r\nTuy nhiên, một số ý tưởng chưa được phát triển đầy đủ, và bài viết có thể được cải thiện với việc cung cấp thêm ví dụ và chi tiết cụ thể.\r\n\r\n\r\nĐiểm: 6.5/9\r\n\r\n\r\n#\r\n Tiêu Chí 2: Coherence and Cohesion (CC)\r\n\r\n\r\nBài viết có một cấu trúc rõ ràng và logic, với mỗi đoạn văn có một chủ đề chính.\r\n\r\n\r\nSử dụng từ nối và các từ chuyển tiếp như \"In detail\", \"On the other hand\", \"First of all\", \"Another advantage\" giúp kết nối các ý tưởng.\r\n\r\n\r\nTuy nhiên, có một số đoạn chuyển tiếp giữa các ý tưởng chưa được mượt mà, và việc sử dụng từ nối có thể được đa dạng hóa hơn.\r\n\r\n\r\nĐiểm: 6.0/9\r\n\r\n\r\n#\r\n Tiêu Chí 3: Lexical Resource (LR)\r\n\r\n\r\nBài viết sử dụng một lượng từ vựng đủ để thể hiện ý tưởng, bao gồm cả từ ngữ liên quan đến chủ đề như \"air pollutants\", \"online courses\", \"flexibility\".\r\n\r\n\r\nTuy nhiên, từ vựng chưa được đa dạng hóa, và có một số từ ngữ được lặp lại nhiều lần.\r\n\r\n\r\nViệc sử dụng từ đồng nghĩa và các cụm từ phức tạp có thể được cải thiện để tăng độ phong phú cho bài viết.\r\n\r\n\r\nĐiểm: 5.5/9\r\n\r\n\r\n#\r\n Tiêu Chí 4: Grammatical Range and Accuracy (GRA)\r\n\r\n\r\nBài viết thể hiện sự kiểm soát tốt về cấu trúc câu, bao gồm cả câu đơn giản và phức tạp.\r\n\r\n\r\nTuy nhiên, vẫn có một số lỗi về ngữ pháp, chẳng hạn như sử dụng thì verb chưa chính xác và thiếu sự đồng nhất về chủ ngữ.\r\n\r\n\r\nĐể cải thiện, cần chú ý đến việc kiểm tra và chỉnh sửa các lỗi ngữ pháp.\r\n\r\n\r\nĐiểm: 5.5/9\r\n\r\n\r\n\r\n Điểm Tổng\r\n\r\n\r\nĐiểm trung bình: 6.0/9\r\n\r\n\r\nBài viết này đạt được điểm trung bình, thể hiện khả năng viết và trình bày ý tưởng một cách rõ ràng. Tuy nhiên, để đạt được điểm cao hơn, cần cải thiện về mặt từ vựng, đa dạng hóa câu và chú ý đến các lỗi ngữ pháp.', '<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Đánh Giá Bài Viết</h6><br />\r\n<br />\r\n#<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu Chí 1: Task Achievement/Response (TA/TR)</h6><br />\r\n<li>Bài viết đã đạt được yêu cầu của đề bài, mô tả và so sánh dữ liệu về mức độ ô nhiễm không khí ở bốn thành phố trong năm 2000.</li><br />\r\n<li>Đối với câu 2, bài viết đã thể hiện quan điểm cá nhân về việc các trường đại học cung cấp khóa học trực tuyến thay vì lớp học truyền thống trên khuôn viên trường.</li><br />\r\n<li>Tuy nhiên, một số ý tưởng chưa được phát triển đầy đủ, và bài viết có thể được cải thiện với việc cung cấp thêm ví dụ và chi tiết cụ thể.</li><br />\r\n<li><strong>Điểm:</strong> 6.5/9</li><br />\r\n<br />\r\n#<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu Chí 2: Coherence and Cohesion (CC)</h6><br />\r\n<li>Bài viết có một cấu trúc rõ ràng và logic, với mỗi đoạn văn có một chủ đề chính.</li><br />\r\n<li>Sử dụng từ nối và các từ chuyển tiếp như &quot;In detail&quot;, &quot;On the other hand&quot;, &quot;First of all&quot;, &quot;Another advantage&quot; giúp kết nối các ý tưởng.</li><br />\r\n<li>Tuy nhiên, có một số đoạn chuyển tiếp giữa các ý tưởng chưa được mượt mà, và việc sử dụng từ nối có thể được đa dạng hóa hơn.</li><br />\r\n<li><strong>Điểm:</strong> 6.0/9</li><br />\r\n<br />\r\n#<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu Chí 3: Lexical Resource (LR)</h6><br />\r\n<li>Bài viết sử dụng một lượng từ vựng đủ để thể hiện ý tưởng, bao gồm cả từ ngữ liên quan đến chủ đề như &quot;air pollutants&quot;, &quot;online courses&quot;, &quot;flexibility&quot;.</li><br />\r\n<li>Tuy nhiên, từ vựng chưa được đa dạng hóa, và có một số từ ngữ được lặp lại nhiều lần.</li><br />\r\n<li>Việc sử dụng từ đồng nghĩa và các cụm từ phức tạp có thể được cải thiện để tăng độ phong phú cho bài viết.</li><br />\r\n<li><strong>Điểm:</strong> 5.5/9</li><br />\r\n<br />\r\n#<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Tiêu Chí 4: Grammatical Range and Accuracy (GRA)</h6><br />\r\n<li>Bài viết thể hiện sự kiểm soát tốt về cấu trúc câu, bao gồm cả câu đơn giản và phức tạp.</li><br />\r\n<li>Tuy nhiên, vẫn có một số lỗi về ngữ pháp, chẳng hạn như <strong>sử dụng thì verb chưa chính xác</strong> và <strong>thiếu sự đồng nhất về chủ ngữ</strong>.</li><br />\r\n<li>Để cải thiện, cần chú ý đến việc kiểm tra và chỉnh sửa các lỗi ngữ pháp.</li><br />\r\n<li><strong>Điểm:</strong> 5.5/9</li><br />\r\n<br />\r\n<h6 class=\"font-weight-bold text-dark mt-2 mb-1\"><i class=\"fas fa-caret-right text-info mr-1\"></i> Điểm Tổng</h6><br />\r\n<li><strong>Điểm trung bình:</strong> 6.0/9</li><br />\r\n<li>Bài viết này đạt được điểm trung bình, thể hiện khả năng viết và trình bày ý tưởng một cách rõ ràng. Tuy nhiên, để đạt được điểm cao hơn, cần cải thiện về mặt từ vựng, đa dạng hóa câu và chú ý đến các lỗi ngữ pháp.</li>', 0, 0, '2026-06-08 14:44:31'),
(55, 8, 67, 0.0, NULL, NULL, 0, 0, '2026-06-08 14:49:25'),
(56, 9, 67, 0.0, 'phát âm chưa tốt', '', 0, 0, '2026-06-08 17:15:21'),
(57, 8, 65, 5.8, NULL, NULL, 11, 19, '2026-06-08 17:29:22'),
(58, 8, 68, 10.0, NULL, NULL, 1, 1, '2026-06-10 22:54:20'),
(59, -1, 71, 0.7, NULL, NULL, 1, 14, '2026-06-11 20:07:16'),
(60, -1, 71, 1.4, NULL, NULL, 2, 14, '2026-06-11 20:11:07'),
(65, 130, 73, 10.0, NULL, NULL, 1, 1, '2026-06-11 23:30:22'),
(66, 130, 74, 10.0, NULL, NULL, 1, 1, '2026-06-11 23:30:31'),
(67, 1, 76, 0.0, NULL, NULL, 0, 40, '2026-06-12 10:55:36'),
(68, 1, 76, 0.0, NULL, NULL, 0, 40, '2026-06-12 11:00:32'),
(69, 1, 76, 0.0, NULL, NULL, 0, 40, '2026-06-12 11:06:58'),
(70, 1, 76, 0.0, NULL, NULL, 0, 40, '2026-06-12 11:12:34');

-- --------------------------------------------------------

--
-- Table structure for table `khach_vang_lai`
--

CREATE TABLE `khach_vang_lai` (
  `id` int(11) NOT NULL,
  `ket_qua_id` int(11) NOT NULL COMMENT 'Liên kết tới id của bảng ket_qua',
  `ho_ten` varchar(255) NOT NULL,
  `so_dien_thoai` varchar(20) NOT NULL,
  `nam_sinh` int(4) DEFAULT NULL,
  `ngay_tao` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `khach_vang_lai`
--

INSERT INTO `khach_vang_lai` (`id`, `ket_qua_id`, `ho_ten`, `so_dien_thoai`, `nam_sinh`, `ngay_tao`) VALUES
(1, 60, 'Nguyễn Hoàng Anh', '0348294976', 2003, '2026-06-11 20:11:07');

-- --------------------------------------------------------

--
-- Table structure for table `khoahoc`
--

CREATE TABLE `khoahoc` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `lich_hoc` varchar(255) DEFAULT NULL,
  `khaigiang` date DEFAULT NULL,
  `hankhaigiang` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `khoahoc`
--

INSERT INTO `khoahoc` (`id`, `name`, `lich_hoc`, `khaigiang`, `hankhaigiang`) VALUES
(1, 'FOUNDATION (4.5-5.0+)', 'Thứ 3,5,7', '2026-06-12', '2026-06-22 00:00:00'),
(2, 'PRE FOUNDATION (4.0-4.5+)', 'Thứ 2,4,6', '2026-06-13', '2026-06-19 00:00:00'),
(4, 'PRE IELTS (2.5-3.5+)', 'Thứ 3,5,7', '2026-05-31', '2026-06-07 00:00:00'),
(5, 'BEGINNER 1', 'Thứ 2,4,6', '2026-05-13', '2026-05-20 00:00:00'),
(6, 'Beginner (khóa đệm)', 'Thứ 3,5,7', '2026-05-27', '2026-06-03 00:00:00'),
(7, 'Khóa luyện đề IELTS', 'Thứ 2,4,6', '2026-05-25', '2026-06-01 00:00:00'),
(10, 'Khóa test', 'Thứ 3, 5, 7', '2026-06-11', '2026-06-18 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `levels`
--

CREATE TABLE `levels` (
  `id` int(11) NOT NULL,
  `level_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `levels`
--

INSERT INTO `levels` (`id`, `level_name`) VALUES
(1, 'Band 4.0 - 5.0 (Pre-IELTS)'),
(2, 'Band 5.0 - 6.0 (IELTS Foundation)'),
(3, 'Band 6.0 - 7.0 (IELTS Intensive)'),
(4, 'Band 7.0+ (IELTS Advanced)');

-- --------------------------------------------------------

--
-- Table structure for table `lichhoc`
--

CREATE TABLE `lichhoc` (
  `id` int(11) NOT NULL,
  `ngayhoc` date NOT NULL,
  `lophoc_id` int(11) NOT NULL,
  `phonghoc_id` int(11) DEFAULT NULL,
  `cahoc_id` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lichhoc`
--

INSERT INTO `lichhoc` (`id`, `ngayhoc`, `lophoc_id`, `phonghoc_id`, `cahoc_id`) VALUES
(2, '2026-05-10', 2, 2, 4),
(4, '2026-05-04', 3, 1, 5),
(5, '2026-05-06', 3, 2, 4),
(6, '2026-05-17', 5, 3, 4),
(7, '2026-05-19', 5, 3, 5),
(8, '2026-05-21', 5, 3, 4),
(9, '2026-05-25', 6, 2, 5),
(10, '2026-05-27', 6, 2, 4),
(11, '2026-05-29', 6, 2, 5),
(12, '2026-06-01', 4, 2, 4),
(13, '2026-05-26', 7, 1, 5),
(14, '2026-05-28', 7, 3, 5),
(15, '2026-05-30', 7, 3, 4),
(16, '2026-05-31', 7, 2, 5),
(18, '2026-06-09', 2, 2, 5),
(19, '2026-06-10', 3, 3, 4),
(20, '2026-06-11', 4, 5, 5),
(21, '2026-06-12', 5, 6, 4),
(22, '2026-06-13', 6, 7, 5),
(23, '2026-06-14', 7, 8, 4),
(24, '2026-06-15', 8, 1, 5),
(26, '2026-06-17', 2, 3, 5),
(27, '2026-06-18', 3, 5, 4),
(28, '2026-06-19', 4, 6, 5),
(29, '2026-06-20', 5, 7, 4),
(30, '2026-06-21', 6, 8, 5),
(31, '2026-06-22', 7, 1, 4),
(32, '2026-06-23', 8, 2, 5),
(34, '2026-06-25', 2, 5, 5),
(35, '2026-06-26', 3, 6, 4),
(36, '2026-06-27', 4, 7, 5),
(37, '2026-06-28', 5, 8, 4),
(38, '2026-06-29', 6, 1, 5),
(39, '2026-06-30', 7, 2, 4),
(40, '2026-07-01', 8, 3, 5),
(42, '2026-07-03', 2, 6, 5),
(43, '2026-07-04', 3, 7, 4),
(44, '2026-07-05', 4, 8, 5),
(45, '2026-07-06', 5, 1, 4),
(46, '2026-07-07', 6, 2, 5),
(47, '2026-07-08', 7, 3, 4),
(48, '2026-07-09', 8, 5, 5),
(50, '2026-07-11', 2, 7, 5),
(51, '2026-07-12', 3, 8, 4),
(52, '2026-07-13', 4, 1, 5),
(53, '2026-07-14', 5, 2, 4),
(54, '2026-07-15', 6, 3, 5),
(56, '2026-06-08', 3, 2, 4),
(57, '2026-06-08', 5, 3, 5),
(58, '2026-06-08', 7, 5, 5),
(59, '2026-06-09', 2, 1, 4),
(60, '2026-06-09', 4, 2, 4),
(61, '2026-06-09', 6, 3, 5),
(62, '2026-06-09', 8, 5, 5),
(64, '2026-06-10', 3, 2, 4),
(65, '2026-06-10', 5, 3, 5),
(66, '2026-06-10', 7, 5, 5),
(67, '2026-06-11', 2, 1, 4),
(68, '2026-06-11', 4, 2, 4),
(69, '2026-06-11', 6, 3, 5),
(70, '2026-06-11', 8, 5, 5),
(72, '2026-06-12', 3, 2, 4),
(73, '2026-06-12', 5, 3, 5),
(74, '2026-06-12', 7, 5, 5),
(75, '2026-06-13', 2, 1, 4),
(76, '2026-06-13', 4, 2, 4),
(77, '2026-06-13', 6, 3, 5),
(78, '2026-06-13', 8, 5, 5),
(80, '2026-06-15', 3, 7, 4),
(81, '2026-06-15', 5, 8, 5),
(82, '2026-06-15', 7, 1, 5),
(83, '2026-06-16', 2, 6, 4),
(84, '2026-06-16', 4, 7, 4),
(85, '2026-06-16', 6, 8, 5),
(86, '2026-06-16', 8, 1, 5),
(88, '2026-06-17', 3, 7, 4),
(89, '2026-06-17', 5, 8, 5),
(90, '2026-06-17', 7, 1, 5),
(91, '2026-06-18', 2, 6, 4),
(92, '2026-06-18', 4, 7, 4),
(93, '2026-06-18', 6, 8, 5),
(94, '2026-06-18', 8, 1, 5),
(96, '2026-06-19', 3, 7, 4),
(97, '2026-06-19', 5, 8, 5),
(98, '2026-06-19', 7, 1, 5),
(99, '2026-06-20', 2, 6, 4),
(100, '2026-06-20', 4, 7, 4),
(101, '2026-06-20', 6, 8, 5),
(102, '2026-06-20', 8, 1, 5),
(104, '2026-06-22', 3, 3, 4),
(105, '2026-06-22', 5, 5, 5),
(106, '2026-06-22', 7, 6, 5),
(107, '2026-06-23', 2, 2, 4),
(108, '2026-06-23', 4, 3, 4),
(109, '2026-06-23', 6, 5, 5),
(110, '2026-06-23', 8, 6, 5),
(112, '2026-06-24', 3, 3, 4),
(113, '2026-06-24', 5, 5, 5),
(114, '2026-06-24', 7, 6, 5),
(115, '2026-06-25', 2, 2, 4),
(116, '2026-06-25', 4, 3, 4),
(117, '2026-06-25', 6, 5, 5),
(118, '2026-06-25', 8, 6, 5),
(120, '2026-06-26', 3, 3, 4),
(121, '2026-06-26', 5, 5, 5),
(122, '2026-06-26', 7, 6, 5),
(123, '2026-06-27', 2, 2, 4),
(124, '2026-06-27', 4, 3, 4),
(125, '2026-06-27', 6, 5, 5),
(126, '2026-06-27', 8, 6, 5),
(128, '2026-06-29', 3, 8, 4),
(129, '2026-06-29', 5, 1, 5),
(130, '2026-06-29', 7, 2, 5),
(131, '2026-06-30', 2, 7, 4),
(132, '2026-06-30', 4, 8, 4),
(133, '2026-06-30', 6, 1, 5),
(134, '2026-06-30', 8, 2, 5),
(136, '2026-07-01', 3, 8, 4),
(137, '2026-07-01', 5, 1, 5),
(138, '2026-07-01', 7, 2, 5),
(139, '2026-07-02', 2, 7, 4),
(140, '2026-07-02', 4, 8, 4),
(141, '2026-07-02', 6, 1, 5),
(142, '2026-07-02', 8, 2, 5),
(144, '2026-07-03', 3, 8, 4),
(145, '2026-07-03', 5, 1, 5),
(146, '2026-07-03', 7, 2, 5),
(147, '2026-07-04', 2, 7, 4),
(148, '2026-07-04', 4, 8, 4),
(149, '2026-07-04', 6, 1, 5),
(150, '2026-07-04', 8, 2, 5),
(152, '2026-07-06', 3, 5, 4),
(153, '2026-07-06', 5, 6, 5),
(154, '2026-07-06', 7, 7, 5),
(155, '2026-07-07', 2, 3, 4),
(156, '2026-07-07', 4, 5, 4),
(157, '2026-07-07', 6, 6, 5),
(158, '2026-07-07', 8, 7, 5),
(160, '2026-07-08', 3, 5, 4),
(161, '2026-07-08', 5, 6, 5),
(162, '2026-07-08', 7, 7, 5),
(163, '2026-07-09', 2, 3, 4),
(164, '2026-07-09', 4, 5, 4),
(165, '2026-07-09', 6, 6, 5),
(166, '2026-07-09', 8, 7, 5),
(168, '2026-07-10', 3, 5, 4),
(169, '2026-07-10', 5, 6, 5),
(170, '2026-07-10', 7, 7, 5),
(171, '2026-07-11', 2, 3, 4),
(172, '2026-07-11', 4, 5, 4),
(173, '2026-07-11', 6, 6, 5),
(174, '2026-07-11', 8, 7, 5),
(176, '2026-07-13', 3, 1, 4),
(177, '2026-07-13', 5, 2, 5),
(178, '2026-07-13', 7, 3, 5),
(179, '2026-07-14', 2, 8, 4),
(180, '2026-07-14', 4, 1, 4),
(181, '2026-07-14', 6, 2, 5),
(182, '2026-07-14', 8, 3, 5),
(184, '2026-07-15', 3, 1, 4),
(185, '2026-07-15', 5, 2, 5),
(186, '2026-07-15', 7, 3, 5),
(188, '2026-06-11', 9, 1, 1),
(189, '2026-06-13', 9, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `loaigiangvien`
--

CREATE TABLE `loaigiangvien` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL COMMENT 'Tên loại giảng viên',
  `mota` text DEFAULT NULL COMMENT 'Mô tả chi tiết',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT 'Ngày tạo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loaigiangvien`
--

INSERT INTO `loaigiangvien` (`id`, `name`, `mota`, `created_at`) VALUES
(1, 'Giảng viên cơ hữu', 'Giảng viên làm việc biên chế, toàn thời gian tại cơ sở đào tạo.', '2026-05-09 13:11:38'),
(2, 'Giảng viên thỉnh giảng', 'Giảng viên được mời đến giảng dạy theo hợp đồng ngắn hạn hoặc theo từng môn.', '2026-05-09 13:11:38'),
(3, 'Trợ giảng', 'Người hỗ trợ giảng viên chính trong việc quản lý lớp, chấm bài hoặc hướng dẫn thực hành.', '2026-05-09 13:11:38');

-- --------------------------------------------------------

--
-- Table structure for table `loaihocvien`
--

CREATE TABLE `loaihocvien` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `loaihocvien`
--

INSERT INTO `loaihocvien` (`id`, `name`) VALUES
(1, 'Luyện thi Đại học'),
(2, 'Luyện thi IELTS'),
(3, 'Cơ bản');

-- --------------------------------------------------------

--
-- Table structure for table `loai_cau_hoi`
--

CREATE TABLE `loai_cau_hoi` (
  `id` int(11) NOT NULL,
  `ten_loai` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `loai_cau_hoi`
--

INSERT INTO `loai_cau_hoi` (`id`, `ten_loai`) VALUES
(1, 'Trắc nghiệm (Chỉ chọn 1 đáp án đúng)'),
(2, 'Chọn nhiều đáp án đúng'),
(3, 'Điền từ vào chỗ trống'),
(4, 'Đúng / Sai / Không đề cập (True / False / Not Given)'),
(5, 'Matching Headings'),
(6, 'Matching Information'),
(7, 'Matching Features'),
(8, 'Sentence Completion'),
(9, 'Summary Completion');

-- --------------------------------------------------------

--
-- Table structure for table `lophoc`
--

CREATE TABLE `lophoc` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `khoahoc_id` int(11) DEFAULT NULL,
  `giangvien_id` int(11) DEFAULT NULL,
  `gioihan` int(20) NOT NULL,
  `status` varchar(50) DEFAULT 'Active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lophoc`
--

INSERT INTO `lophoc` (`id`, `name`, `khoahoc_id`, `giangvien_id`, `gioihan`, `status`) VALUES
(2, 'Lớp Tiếng Anh Giao Tiếp Tối 3-5-7', 2, 5, 15, 'Active'),
(3, 'BEIE101793', 4, 2, 15, 'Active'),
(4, 'Lớp bổ trợ', 2, 6, 15, 'Active'),
(5, 'Lớp Speaking', 4, 5, 15, 'Active'),
(6, 'LD-123', 8, 5, 15, 'Active'),
(7, 'Lớp luyện đề', 7, 6, 15, 'Active'),
(8, 'Lớp chữa đề', 7, 6, 15, 'Active'),
(9, 'Lớp Test', 10, 17, 20, 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `lophoc_hocvien`
--

CREATE TABLE `lophoc_hocvien` (
  `lophoc_id` int(11) NOT NULL,
  `hocvien_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `lophoc_hocvien`
--

INSERT INTO `lophoc_hocvien` (`lophoc_id`, `hocvien_id`) VALUES
(2, 6),
(2, 8),
(2, 9),
(2, 10),
(2, 46),
(2, 47),
(2, 48),
(2, 49),
(2, 50),
(2, 86),
(2, 87),
(2, 88),
(2, 89),
(2, 90),
(3, 11),
(3, 12),
(3, 13),
(3, 14),
(3, 15),
(3, 51),
(3, 52),
(3, 53),
(3, 54),
(3, 55),
(3, 91),
(3, 92),
(3, 93),
(3, 94),
(3, 95),
(4, 16),
(4, 17),
(4, 18),
(4, 19),
(4, 20),
(4, 56),
(4, 57),
(4, 58),
(4, 59),
(4, 60),
(4, 96),
(4, 97),
(4, 98),
(4, 99),
(4, 100),
(5, 21),
(5, 22),
(5, 23),
(5, 24),
(5, 25),
(5, 61),
(5, 62),
(5, 63),
(5, 64),
(5, 65),
(5, 101),
(5, 102),
(5, 103),
(5, 104),
(5, 105),
(6, 26),
(6, 27),
(6, 28),
(6, 29),
(6, 30),
(6, 66),
(6, 67),
(6, 68),
(6, 69),
(6, 70),
(6, 106),
(6, 107),
(6, 108),
(6, 109),
(6, 110),
(7, 31),
(7, 32),
(7, 33),
(7, 34),
(7, 35),
(7, 71),
(7, 72),
(7, 73),
(7, 74),
(7, 75),
(7, 111),
(7, 112),
(7, 113),
(7, 114),
(7, 115),
(8, 36),
(8, 37),
(8, 38),
(8, 39),
(8, 40),
(8, 76),
(8, 77),
(8, 78),
(8, 79),
(8, 80),
(8, 116),
(8, 117),
(8, 118),
(8, 119),
(8, 120),
(9, 130);

-- --------------------------------------------------------

--
-- Table structure for table `lop_dethi`
--

CREATE TABLE `lop_dethi` (
  `id` int(11) NOT NULL,
  `lop_id` int(11) NOT NULL,
  `dethi_id` int(11) NOT NULL,
  `ngay_giao` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `phonghoc`
--

CREATE TABLE `phonghoc` (
  `id` int(11) NOT NULL,
  `ten_phong` varchar(255) NOT NULL,
  `suc_chua` int(11) DEFAULT 30
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `phonghoc`
--

INSERT INTO `phonghoc` (`id`, `ten_phong`, `suc_chua`) VALUES
(1, 'Phòng A101', 40),
(2, 'Phòng A102', 40),
(3, 'Phòng B201', 30),
(5, 'Phòng B202', 30),
(6, 'Phòng B203', 45),
(7, 'Phòng C301', 60),
(8, 'Phòng C302\r\n\r\n', 20);

-- --------------------------------------------------------

--
-- Table structure for table `tuvan`
--

CREATE TABLE `tuvan` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `target` varchar(50) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `trang_thai` tinyint(1) NOT NULL DEFAULT 0,
  `admin_note` varchar(255) DEFAULT NULL,
  `khoa_hoc_sap_mo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tuvan`
--

INSERT INTO `tuvan` (`id`, `fullname`, `phone`, `target`, `message`, `trang_thai`, `admin_note`, `khoa_hoc_sap_mo`, `created_at`) VALUES
(4, 'Nguyễn Hoàng Anh', '0348294976', '7.0+', '', 1, NULL, NULL, '2026-05-30 08:01:16'),
(5, 'Lâm Thành Công', '0356994263', '4.5-5.5', 'tôi muốn hỏi về học phí', 0, NULL, NULL, '2026-06-08 16:08:14'),
(17, 'Nguyễn Thị Phương', '0795313264', '6.0-6.5', 'tôi muốn hỏi học phí của khóa học tôi đang quan tâm', 0, NULL, 'FOUNDATION (4.5-5.0+)', '2026-06-09 02:22:57');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `ngaysinh` datetime DEFAULT NULL,
  `chucvu_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'Hoạt động',
  `role` int(1) DEFAULT 1 COMMENT '1: Admin, 2: GiangVien',
  `loaigiangvien_id` int(11) DEFAULT NULL COMMENT 'Dành riêng cho giảng viên',
  `diachi` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT 'default-avatar.png',
  `reset_otp` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `password`, `phone`, `email`, `ngaysinh`, `chucvu_id`, `status`, `role`, `loaigiangvien_id`, `diachi`, `avatar`, `reset_otp`, `reset_expires`) VALUES
(1, 'Admin Hệ Thống 1', '$2y$10$Xy03szFCPCOeQ2ar47D.BO0LQY2hXAEBWkF0qT9KrAFAdPj0YxdJG', '0999888777', 'nguyenhoanganha288@gmail.com', '1990-01-01 00:00:00', 1, 'Hoạt động', 1, NULL, 'An Lão', '1781201833_6a2afba94806c.jpg', NULL, NULL),
(2, 'Trần Giáo Viên', '123', '0911222333', 'anh93@st.vimaru.edu.vn', '1985-06-15 00:00:00', 2, 'Hoạt động', 2, 2, 'fff', '1781202704_6a2aff104de5f.png', NULL, NULL),
(3, 'Nguyễn Hoàng Diệu Linh', '123\r\n', '0988777666', 'anh868@st.vimaru.edu.vn', '1998-12-20 00:00:00', 3, 'Tạm khóa', 2, 1, 'Cát Hải', 'avatar_6a2aff2960a007.97751078.png', NULL, NULL),
(5, 'Nguyễn Thị Hà Oanh', '123', '0356994263', 'a68@st.vimaru.edu.vn', '2026-05-21 00:00:00', 2, 'Hoạt động', 2, 1, 'Vĩnh Hòa', 'avatar_6a2b00dfd07ae9.68964564.png', NULL, NULL),
(6, 'Phạm Thi Yến', '123', '03665388761', 'yen110512@gmail.com', '1982-07-05 22:12:00', NULL, 'Hoạt động', 2, 2, 'Hà Nội', 'default-avatar.png', NULL, NULL),
(10, 'Nguyễn Văn Hùng', '123456', '0912345678', 'hung.nv@gmail.com', '1985-03-15 08:00:00', NULL, 'Hoạt động', 2, 1, 'Hà Nội', 'default-avatar.png', NULL, NULL),
(11, 'Trần Thị Mai', '123456', '0923456789', 'mai.tt@gmail.com', '1988-07-22 09:30:00', NULL, 'Hoạt động', 2, 1, 'Đà Nẵng', 'default-avatar.png', NULL, NULL),
(12, 'Lê Hoàng Long', '123456', '0934567890', 'long.lh@gmail.com', '1990-11-05 14:15:00', NULL, 'Hoạt động', 2, 2, 'TP. Hồ Chí Minh', 'default-avatar.png', NULL, NULL),
(13, 'Phạm Thanh Hương', '123456', '0945678901', 'huong.pt@gmail.com', '1983-05-18 10:00:00', NULL, 'Hoạt động', 2, 1, 'Hải Phòng', 'default-avatar.png', NULL, NULL),
(14, 'Vũ Minh Đức', '123456', '0956789012', 'duc.vm@gmail.com', '1992-02-28 16:45:00', NULL, 'Hoạt động', 2, 2, 'Cần Thơ', 'default-avatar.png', NULL, NULL),
(15, 'Hoàng Kim Dung', '123456', '0967890123', 'dung.hk@gmail.com', '1987-09-09 08:30:00', NULL, 'Hoạt động', 2, 1, 'Nghệ An', 'default-avatar.png', NULL, NULL),
(17, 'Văn A', '$2y$10$R06/fEQF14SJET0Mo1lJFeOsZJjIjJSiIW4wO3/JJcciRmkhFH026', '1234567890', 'anh93868@st.vimaru.edu.vn', '2026-06-11 00:00:00', NULL, 'Hoạt động', 2, 2, 'An Lão', 'default-avatar.png', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bai_doc_audio`
--
ALTER TABLE `bai_doc_audio`
  ADD PRIMARY KEY (`id`),
  ADD KEY `dethi_id` (`dethi_id`),
  ADD KEY `loai_thanh_phan` (`loai_thanh_phan`);

--
-- Indexes for table `cahoc`
--
ALTER TABLE `cahoc`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cau_hoi`
--
ALTER TABLE `cau_hoi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `bai_doc_id` (`bai_doc_id`),
  ADD KEY `loai_ky_nang` (`loai_ky_nang`);

--
-- Indexes for table `chinhanh`
--
ALTER TABLE `chinhanh`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chi_tiet_ket_qua`
--
ALTER TABLE `chi_tiet_ket_qua`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `chucvu`
--
ALTER TABLE `chucvu`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `danhmuc_chinh`
--
ALTER TABLE `danhmuc_chinh`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `danhmuc_chitiet`
--
ALTER TABLE `danhmuc_chitiet`
  ADD PRIMARY KEY (`id`),
  ADD KEY `danhmuc_chinh_id` (`danhmuc_chinh_id`);

--
-- Indexes for table `danh_gia_buoi_hoc`
--
ALTER TABLE `danh_gia_buoi_hoc`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_lichhoc` (`lichhoc_id`);

--
-- Indexes for table `dethi`
--
ALTER TABLE `dethi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `level_id` (`level_id`),
  ADD KEY `fk_dethi_danhmuc_chitiet` (`danhmuc_chitiet_id`);

--
-- Indexes for table `diem_danh`
--
ALTER TABLE `diem_danh`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_attendance` (`lophoc_id`,`hocvien_id`,`ngay_diem_danh`),
  ADD KEY `fk_diemdanh_lichhoc` (`lichhoc_id`);

--
-- Indexes for table `hocphi`
--
ALTER TABLE `hocphi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hocvien`
--
ALTER TABLE `hocvien`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loaihocvien_id` (`loaihocvien_id`);

--
-- Indexes for table `ket_qua`
--
ALTER TABLE `ket_qua`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `khach_vang_lai`
--
ALTER TABLE `khach_vang_lai`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ket_qua_id` (`ket_qua_id`);

--
-- Indexes for table `khoahoc`
--
ALTER TABLE `khoahoc`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `levels`
--
ALTER TABLE `levels`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lichhoc`
--
ALTER TABLE `lichhoc`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lophoc_id` (`lophoc_id`),
  ADD KEY `phonghoc_id` (`phonghoc_id`);

--
-- Indexes for table `loaigiangvien`
--
ALTER TABLE `loaigiangvien`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loaihocvien`
--
ALTER TABLE `loaihocvien`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `loai_cau_hoi`
--
ALTER TABLE `loai_cau_hoi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lophoc`
--
ALTER TABLE `lophoc`
  ADD PRIMARY KEY (`id`),
  ADD KEY `khoahoc_id` (`khoahoc_id`),
  ADD KEY `giangvien_id` (`giangvien_id`);

--
-- Indexes for table `lophoc_hocvien`
--
ALTER TABLE `lophoc_hocvien`
  ADD PRIMARY KEY (`lophoc_id`,`hocvien_id`),
  ADD KEY `hocvien_id` (`hocvien_id`);

--
-- Indexes for table `lop_dethi`
--
ALTER TABLE `lop_dethi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lop_id` (`lop_id`),
  ADD KEY `dethi_id` (`dethi_id`);

--
-- Indexes for table `phonghoc`
--
ALTER TABLE `phonghoc`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tuvan`
--
ALTER TABLE `tuvan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `chucvu_id` (`chucvu_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bai_doc_audio`
--
ALTER TABLE `bai_doc_audio`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `cahoc`
--
ALTER TABLE `cahoc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `cau_hoi`
--
ALTER TABLE `cau_hoi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=545;

--
-- AUTO_INCREMENT for table `chinhanh`
--
ALTER TABLE `chinhanh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `chi_tiet_ket_qua`
--
ALTER TABLE `chi_tiet_ket_qua`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=384;

--
-- AUTO_INCREMENT for table `chucvu`
--
ALTER TABLE `chucvu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `danhmuc_chinh`
--
ALTER TABLE `danhmuc_chinh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `danhmuc_chitiet`
--
ALTER TABLE `danhmuc_chitiet`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `danh_gia_buoi_hoc`
--
ALTER TABLE `danh_gia_buoi_hoc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `dethi`
--
ALTER TABLE `dethi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `diem_danh`
--
ALTER TABLE `diem_danh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=334;

--
-- AUTO_INCREMENT for table `hocphi`
--
ALTER TABLE `hocphi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `hocvien`
--
ALTER TABLE `hocvien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `ket_qua`
--
ALTER TABLE `ket_qua`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `khach_vang_lai`
--
ALTER TABLE `khach_vang_lai`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `khoahoc`
--
ALTER TABLE `khoahoc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `levels`
--
ALTER TABLE `levels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `lichhoc`
--
ALTER TABLE `lichhoc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=190;

--
-- AUTO_INCREMENT for table `loaigiangvien`
--
ALTER TABLE `loaigiangvien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `loaihocvien`
--
ALTER TABLE `loaihocvien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `loai_cau_hoi`
--
ALTER TABLE `loai_cau_hoi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `lophoc`
--
ALTER TABLE `lophoc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `lop_dethi`
--
ALTER TABLE `lop_dethi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `phonghoc`
--
ALTER TABLE `phonghoc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `tuvan`
--
ALTER TABLE `tuvan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bai_doc_audio`
--
ALTER TABLE `bai_doc_audio`
  ADD CONSTRAINT `bai_doc_audio_ibfk_1` FOREIGN KEY (`dethi_id`) REFERENCES `dethi` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `bai_doc_audio_ibfk_2` FOREIGN KEY (`loai_thanh_phan`) REFERENCES `danhmuc_chinh` (`id`);

--
-- Constraints for table `cau_hoi`
--
ALTER TABLE `cau_hoi`
  ADD CONSTRAINT `cau_hoi_ibfk_1` FOREIGN KEY (`bai_doc_id`) REFERENCES `bai_doc_audio` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `cau_hoi_ibfk_2` FOREIGN KEY (`loai_ky_nang`) REFERENCES `danhmuc_chinh` (`id`);

--
-- Constraints for table `danhmuc_chitiet`
--
ALTER TABLE `danhmuc_chitiet`
  ADD CONSTRAINT `danhmuc_chitiet_ibfk_1` FOREIGN KEY (`danhmuc_chinh_id`) REFERENCES `danhmuc_chinh` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `danh_gia_buoi_hoc`
--
ALTER TABLE `danh_gia_buoi_hoc`
  ADD CONSTRAINT `danh_gia_buoi_hoc_ibfk_1` FOREIGN KEY (`lichhoc_id`) REFERENCES `lichhoc` (`id`);

--
-- Constraints for table `dethi`
--
ALTER TABLE `dethi`
  ADD CONSTRAINT `dethi_ibfk_1` FOREIGN KEY (`level_id`) REFERENCES `levels` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_dethi_danhmuc_chitiet` FOREIGN KEY (`danhmuc_chitiet_id`) REFERENCES `danhmuc_chitiet` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `diem_danh`
--
ALTER TABLE `diem_danh`
  ADD CONSTRAINT `fk_diemdanh_lichhoc` FOREIGN KEY (`lichhoc_id`) REFERENCES `lichhoc` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `hocvien`
--
ALTER TABLE `hocvien`
  ADD CONSTRAINT `hocvien_ibfk_1` FOREIGN KEY (`loaihocvien_id`) REFERENCES `loaihocvien` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `lichhoc`
--
ALTER TABLE `lichhoc`
  ADD CONSTRAINT `lichhoc_ibfk_1` FOREIGN KEY (`lophoc_id`) REFERENCES `lophoc` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `lichhoc_ibfk_2` FOREIGN KEY (`phonghoc_id`) REFERENCES `phonghoc` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `lophoc`
--
ALTER TABLE `lophoc`
  ADD CONSTRAINT `fk_lophoc_users` FOREIGN KEY (`giangvien_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `lophoc_hocvien`
--
ALTER TABLE `lophoc_hocvien`
  ADD CONSTRAINT `lophoc_hocvien_ibfk_1` FOREIGN KEY (`lophoc_id`) REFERENCES `lophoc` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `lophoc_hocvien_ibfk_2` FOREIGN KEY (`hocvien_id`) REFERENCES `hocvien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `lop_dethi`
--
ALTER TABLE `lop_dethi`
  ADD CONSTRAINT `lop_dethi_ibfk_1` FOREIGN KEY (`lop_id`) REFERENCES `lophoc` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `lop_dethi_ibfk_2` FOREIGN KEY (`dethi_id`) REFERENCES `dethi` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`chucvu_id`) REFERENCES `chucvu` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
