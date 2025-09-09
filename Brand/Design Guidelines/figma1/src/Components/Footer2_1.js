import React from 'react'
import './Footer2_1.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function Footer2_1 () {
	return (
		<div className='Footer2_1_Footer2'>
			<div className='Content'>
				<div className='Newsletter'>
					<div className='logo'>
						<img className='Vector' src = {ImgAsset.Footer2_1_Vector} />
						<img className='Vector_1' src = {ImgAsset.Footer2_1_Vector_1} />
						<img className='Vector_2' src = {ImgAsset.Footer2_1_Vector_2} />
						<img className='Vector_3' src = {ImgAsset.Footer2_1_Vector_3} />
					</div>
					<span className='Joinournewslettertostayuptodateonfeaturesandreleases'>Join our newsletter to stay up to date on features and releases.</span>
					<div className='Actions'>
						<div className='Form'>
							<undefined className='TextInput'/>
							<undefined className='Button'/>
						</div>
						<span className='BysubscribingyouagreetowithourPrivacyPolicyandprovideconsenttoreceiveupdatesfromourcompany'>By subscribing you agree to with our Privacy Policy and provide consent to receive updates from our company.</span>
					</div>
				</div>
				<div className='Links'>
					<div className='Column'>
						<span className='ColumnOne'>Column One</span>
						<div className='FooterLinks'>
							<div className='Link'>
								<span className='LinkOne'>Link One</span>
							</div>
							<div className='Link_1'>
								<span className='LinkTwo'>Link Two</span>
							</div>
							<div className='Link_2'>
								<span className='LinkThree'>Link Three</span>
							</div>
							<div className='Link_3'>
								<span className='LinkFour'>Link Four</span>
							</div>
							<div className='Link_4'>
								<span className='LinkFive'>Link Five</span>
							</div>
						</div>
					</div>
					<div className='Column_1'>
						<span className='ColumnTwo'>Column Two</span>
						<div className='FooterLinks_1'>
							<div className='Link_5'>
								<span className='LinkSix'>Link Six</span>
							</div>
							<div className='Link_6'>
								<span className='LinkSeven'>Link Seven</span>
							</div>
							<div className='Link_7'>
								<span className='LinkEight'>Link Eight</span>
							</div>
							<div className='Link_8'>
								<span className='LinkNine'>Link Nine</span>
							</div>
							<div className='Link_9'>
								<span className='LinkTen'>Link Ten</span>
							</div>
						</div>
					</div>
					<div className='Column_2'>
						<span className='FollowUs'>Follow Us</span>
						<div className='SocialLinks'>
							<div className='Link_10'>
								<undefined className='IconFacebook'/>
								<span className='Facebook'>Facebook</span>
							</div>
							<div className='Link_11'>
								<undefined className='IconInstagram'/>
								<span className='Instagram'>Instagram</span>
							</div>
							<div className='Link_12'>
								<undefined className='IconTwitter'/>
								<span className='Twitter'>Twitter</span>
							</div>
							<div className='Link_13'>
								<undefined className='IconLinkedIn'/>
								<span className='LinkedIn'>LinkedIn</span>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div className='Credits'>
				<div className='Divider'/>
				<div className='Row'>
					<span className='_2023RelumeAllrightsreserved'>© 2023 Relume. All rights reserved.</span>
					<div className='FooterLinks_2'>
						<span className='PrivacyPolicy'>Privacy Policy</span>
						<span className='TermsofService'>Terms of Service</span>
						<span className='CookiesSettings'>Cookies Settings</span>
					</div>
				</div>
			</div>
		</div>
	)
}